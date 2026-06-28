<?php
require_once './Models/ContractModel.php';

class ContractController
{
    private $contractModel;
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        $this->contractModel = new ContractModel($db);
    }

    public function index()
    {
        if (empty($_SESSION['user_id'])) {
            header("Location: admin.php?controller=auth&action=index");
            exit();
        }

        $trang      = max(1, (int)($_GET['page'] ?? 1));
        $tu_khoa    = trim($_GET['search'] ?? '');
        $trang_thai = trim($_GET['trang_thai'] ?? '');
        $sap_xep    = trim($_GET['sap_xep'] ?? 'id_desc');

        $ket_qua        = $this->contractModel->contract_lay_phan_trang($trang, $tu_khoa, $trang_thai, $sap_xep);
        $phong_trong    = $this->contractModel->contract_lay_phong_trong();
        $danh_sach_user = $this->contractModel->contract_lay_tai_khoan_nguoi_thue();
        $thong_ke       = $this->contractModel->contract_thong_ke();
        $tat_ca_dich_vu = $this->db->query("SELECT * FROM dich_vu ORDER BY ten_dich_vu ASC")->fetchAll(PDO::FETCH_ASSOC);

        $page_title = "Quản lý hợp đồng thuê phòng";

        $danh_sach  = $ket_qua['danh_sach'];
        $tong_trang = $ket_qua['tong_trang'];
        require_once './views/admin/Contract/index.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'phong_id'           => (int)($_POST['phong_id'] ?? 0),
                'nguoi_thue_id'      => (int)($_POST['tai_khoan_id'] ?? 0),
                'ngay_bat_dau'       => !empty($_POST['ngay_bat_dau']) ? $_POST['ngay_bat_dau'] : date('Y-m-d'),
                'ngay_ket_thuc'      => !empty($_POST['ngay_ket_thuc']) ? $_POST['ngay_ket_thuc'] : null,
                'tien_coc'           => (float)($_POST['tien_coc'] ?? 0),
                'gia_thue'           => (float)($_POST['gia_thue'] ?? 0),
                'chi_so_dien_dau_ky' => (int)($_POST['chi_so_dien_dau'] ?? 0),
                'chi_so_nuoc_dau_ky' => (int)($_POST['chi_so_nuoc_dau'] ?? 0),
                'dieu_khoan'         => !empty($_POST['dieu_khoan']) ? trim($_POST['dieu_khoan']) : null,
                'trang_thai'         => 'hieu_luc'
            ];

            $thanh_vien_ids = $_POST['thanh_vien_ids'] ?? [];
            $dich_vu_ids    = $_POST['dich_vu_ids'] ?? [];


            if ($data['phong_id'] > 0 && $data['nguoi_thue_id'] > 0) {
                $hop_dong_id = $this->contractModel->contract_them_moi($data, $thanh_vien_ids, $dich_vu_ids);
                if ($hop_dong_id) {
                    header("Location: admin.php?controller=contract&thong_bao=success");
                    exit();
                }
            }
        }
        header("Location: admin.php?controller=contract&thong_bao=error");
        exit();
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id_hd'] ?? 0);
            if ($id > 0) {
                $data = [
                    'phong_id'   => (int)$_POST['phong_id'],
                    'gia_thue'   => (float)$_POST['gia_thue'],
                    'tien_coc'   => (float)$_POST['tien_coc'],
                    'dieu_khoan' => $_POST['dieu_khoan']
                ];

                $thanh_vien_ghep = $_POST['thanh_vien_ghep'] ?? [];

                if ($this->contractModel->contract_cap_nhat($id, $data, $thanh_vien_ghep)) {
                header("Location: admin.php?controller=contract&thong_bao=updated");
                exit();
                }
            }
            header("Location: admin.php?controller=contract&thong_bao=error");
            exit();
        }
    }

    public function detail()
    {
        $id = (int)($_GET['id'] ?? 0);
        $hd = $this->contractModel->contract_lay_theo_id($id);
        require_once './views/admin/Contract/detail.php';
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        $hd = $this->contractModel->contract_lay_theo_id($id);

        $tat_ca_phong = $this->contractModel->contract_lay_tat_ca_phong_ho_tro_sua($id);
        $danh_sach_user = $this->contractModel->contract_lay_tai_khoan_nguoi_thue();
        require_once './views/admin/Contract/edit.php';
    }

    public function terminate()
    {

        $id = (int)($_GET['id'] ?? 0);

        if ($id > 0) {
            $this->contractModel->contract_ket_thuc($id);
        }

        header("Location: admin.php?controller=contract&thong_bao=terminated");
        exit();
    }
}
