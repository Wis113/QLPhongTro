<?php
require_once './Models/UserModel.php';

class UserController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new UserModel($db);
    }

    public function index() {
        $trang_hien_tai = max(1, (int)($_GET['page'] ?? 1));
        $tu_khoa        = trim($_GET['search'] ?? '');
        $vai_tro        = trim($_GET['vai_tro'] ?? '');
        $sap_xep        = trim($_GET['sap_xep'] ?? 'id_desc');

        $ket_qua = $this->userModel->user_lay_phan_trang($trang_hien_tai, $tu_khoa, $vai_tro, $sap_xep);

        $data = array_merge($ket_qua, [
            'page'       => $trang_hien_tai,
            'search'     => $tu_khoa,
            'role'       => $vai_tro,
            'sort'       => $sap_xep,
            'page_title' => 'Quản lý tài khoản người dùng'
        ]);

        extract($data);
        require_once './views/admin/User/index.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $du_lieu = $this->_user_lay_du_lieu_form();
            
            if ($this->userModel->user_email_ton_tai($du_lieu['email'])) {
                header("Location: admin.php?controller=user&thong_bao=error&ly_do=email_ton_tai");
                exit();
            }

            $thanh_cong = $this->userModel->user_tao_moi($du_lieu);
            header("Location: admin.php?controller=user&thong_bao=" . ($thanh_cong ? 'added' : 'error'));
            exit();
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $du_lieu = $this->_user_lay_du_lieu_form();

            if ($this->userModel->user_email_ton_tai($du_lieu['email'], $id)) {
                header("Location: admin.php?controller=user&thong_bao=error&ly_do=email_ton_tai");
                exit();
            }

            $thanh_cong = $this->userModel->user_cap_nhat($id, $du_lieu);
            header("Location: admin.php?controller=user&thong_bao=" . ($thanh_cong ? 'updated' : 'error'));
            exit();
        }
    }

    public function delete() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->userModel->user_xoa($id);
        }
        header("Location: admin.php?controller=user&thong_bao=deleted");
        exit();
    }

    private function _user_lay_du_lieu_form() {
        return [
            'ten_tk' => trim($_POST['ten_tk'] ?? ''), 
            'email'         => trim($_POST['email'] ?? ''),
            'so_dien_thoai' => trim($_POST['so_dien_thoai'] ?? ''),
            'vai_tro'       => $_POST['vai_tro'] ?? 'nguoi_thue',
            'mat_khau'      => $_POST['mat_khau'] ?? ''
        ];
    }
}