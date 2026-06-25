<?php
require_once './Models/TenantModel.php';

class TenantController
{
    private $tenantModel;

    public function __construct($db)
    {
        $this->tenantModel = new TenantModel($db);
    }

    public function index()
    {
        $trang_hien_tai = max(1, (int)($_GET['page'] ?? 1));
        $tu_khoa        = trim($_GET['search'] ?? '');
        $gioi_tinh      = trim($_GET['gioi_tinh'] ?? '');
        $sap_xep        = trim($_GET['sap_xep'] ?? 'id_desc');

        $ket_qua      = $this->tenantModel->tenant_lay_phan_trang($trang_hien_tai, $tu_khoa, $gioi_tinh, $sap_xep);
        $thong_ke     = $this->tenantModel->tenant_thong_ke();
        $ds_tai_khoan = $this->tenantModel->tenant_lay_tai_khoan_chua_co_ho_so();

        $data = [
            'danh_sach'    => $ket_qua['danh_sach'],
            'tong_so_trang' => $ket_qua['tong_so_trang'],
            'tong_ban_ghi' => $ket_qua['tong_ban_ghi'],
            'thong_ke'     => $thong_ke,
            'ds_tai_khoan' => $ds_tai_khoan,
            'page'         => $trang_hien_tai,
            'search'       => $tu_khoa,
            'gioi_tinh'    => $gioi_tinh,
            'sort'         => $sap_xep,
            'page_title'   => 'Quản lý thông tin khách thuê phòng'
        ];

        extract($data);
        require_once './views/admin/Tenant/index.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $du_lieu = $this->_lay_du_lieu_form();

            if ($du_lieu['ho_ten'] === '') {
                header("Location: admin.php?controller=tenant&thong_bao=error&ly_do=TrongTen");
                exit();
            }

            $thanh_cong = $this->tenantModel->tenant_tao_moi($du_lieu);
            header("Location: admin.php?controller=tenant&thong_bao=" . ($thanh_cong ? 'added' : 'error'));
            exit();
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id_nt'] ?? 0);
            $du_lieu = $this->_lay_du_lieu_form();

            if ($id <= 0 || $du_lieu['ho_ten'] === '') {
                header("Location: admin.php?controller=tenant&thong_bao=error");
                exit();
            }
            $thanh_cong = $this->tenantModel->tenant_cap_nhat($id, $du_lieu);
            header("Location: admin.php?controller=tenant&thong_bao=" . ($thanh_cong ? 'updated' : 'error'));
            exit();
        }
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->tenantModel->tenant_xoa($id);
        }
        header("Location: admin.php?controller=tenant&thong_bao=deleted");
        exit();
    }

    public function detail()
    {
        $id = (int)($_GET['id'] ?? 0);
        $nt = $this->tenantModel->tenant_lay_theo_id($id);
        require_once './views/admin/Tenant/detail.php';
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);
        $nt = $this->tenantModel->tenant_lay_theo_id($id);
        $ds_tai_khoan = $this->tenantModel->tenant_lay_tai_khoan_chua_co_ho_so();
        require_once './views/admin/Tenant/edit.php';
    }

    private function _lay_du_lieu_form()
    {
        return [
            'ho_ten'       => trim($_POST['ho_ten'] ?? ''),
            'so_dien_thoai' => trim($_POST['so_dien_thoai'] ?? ''),
            'cccd'         => trim($_POST['cccd'] ?? ''),
            'ngay_sinh'    => trim($_POST['ngay_sinh'] ?? ''),
            'gioi_tinh'    => trim($_POST['gioi_tinh'] ?? ''),
            'tai_khoan_id' => trim($_POST['tai_khoan_id'] ?? '') !== '' ? (int)$_POST['tai_khoan_id'] : null,
            'ngay_vao'     => trim($_POST['ngay_vao'] ?? ''),
            'dia_chi'      => trim($_POST['dia_chi'] ?? '')
        ];
    }

    public function store_initial() {
    header('Content-Type: application/json; charset=utf-8');
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $du_lieu_nhap = json_decode(file_get_contents('php://input'), true);
    $tai_khoan_id = $_SESSION['user_id'] ?? 0;

    if ($tai_khoan_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.']);
        exit();
    }

    $ho_ten    = trim($du_lieu_nhap['ho_ten'] ?? '');
    $sdt       = trim($du_lieu_nhap['so_dien_thoai'] ?? ''); 
    $cccd      = trim($du_lieu_nhap['cccd'] ?? '');
    $ngay_sinh = trim($du_lieu_nhap['ngay_sinh'] ?? '');
    $gioi_tinh = trim($du_lieu_nhap['gioi_tinh'] ?? '');
    $dia_chi   = trim($du_lieu_nhap['dia_chi'] ?? '');

    if (!$ho_ten || !$sdt || !$cccd || !$ngay_sinh || !$gioi_tinh || !$dia_chi) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ tất cả thông tin bắt buộc!']);
        exit();
    }

    $thanh_cong = $this->tenantModel->tenant_tao_moi([
        'ho_ten'        => $ho_ten,
        'so_dien_thoai' => $sdt,
        'cccd'          => $cccd,
        'ngay_sinh'     => $ngay_sinh,
        'gioi_tinh'     => $gioi_tinh,
        'dia_chi'       => $dia_chi,
        'tai_khoan_id'  => $tai_khoan_id,
    ]);

    if ($thanh_cong) {
        unset($_SESSION['BAT_BUOC_NHAP_HO_SO']);
        echo json_encode(['success' => true, 'message' => 'Kích hoạt hồ sơ thành công! Đang chuyển hướng...']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra trong quá trình ghi dữ liệu vào hệ thống.']);
    }
    exit();
}

}
