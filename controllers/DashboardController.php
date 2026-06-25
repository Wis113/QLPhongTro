<?php
require_once './Models/DashboardModel.php';

if (!function_exists('getMucDoInfo')) {
    function getMucDoInfo($muc_do) {
        $map = [
            'thap'       => ['label' => 'Thấp',       'class' => 'bg-secondary'],
            'trung_binh' => ['label' => 'Trung bình', 'class' => 'bg-info text-dark'],
            'cao'        => ['label' => 'Cao',        'class' => 'bg-warning text-dark'],
            'khan_cap'   => ['label' => 'Khẩn cấp',   'class' => 'bg-danger']
        ];
        
        return $map[$muc_do] ?? ['label' => ucfirst($muc_do), 'class' => 'bg-secondary'];
    }
}

class DashboardController {
    private $dashboardModel;

    public function __construct($db) {
        $this->dashboardModel = new DashboardModel($db);
   
    }

    public function index() {
        if (empty($_SESSION['user_id'])) {
            header("Location: admin.php?controller=auth&action=index");
            exit();
        }

$rawReports = $this->dashboardModel->dashboard_lay_su_co_canh_bao();
$urgentReports = [];
$khancap_count = 0;
$quahan_count = 0;

foreach($rawReports as $r) {
    $should_add = false;
    $ngay_qua_han = (int)($r['ngay_qua_han'] ?? 0);

    // 1. Logic cho Khẩn cấp: Luôn thêm
    if ($r['muc_do_uu_tien'] == 'khan_cap') {
        $should_add = true;
        $khancap_count++;
    } 
    // 2. Logic cho Cao: Báo nếu trễ >= 1 ngày
    elseif ($r['muc_do_uu_tien'] == 'cao' && $ngay_qua_han >= 1) {
        $should_add = true;
        $quahan_count++;
    }
    elseif ($ngay_qua_han >= 3) {
        $should_add = true;
        $quahan_count++;
    }

    if ($should_add) {
        $urgentReports[] = $r;
    }
}
        $thong_ke_phong     = $this->dashboardModel->dashboard_thong_ke_phong();
        $tong_khach_thue    = $this->dashboardModel->dashboard_tong_khach_thue();
        $doanh_thu_thang    = $this->dashboardModel->dashboard_doanh_thu_thang_nay();
        $hd_chua_tt         = $this->dashboardModel->dashboard_hoa_don_chua_thanh_toan();
        $hd_sap_het_han     = $this->dashboardModel->dashboard_hop_dong_sap_het_han();
        $doanh_thu_6_thang  = $this->dashboardModel->dashboard_doanh_thu_6_thang();
        $hoa_don_gan_nhat   = $this->dashboardModel->dashboard_hoa_don_gan_nhat();
        $hop_dong_hieu_luc  = $this->dashboardModel->dashboard_hop_dong_hieu_luc();
        $tong_doanh_thu     = $this->dashboardModel->dashboard_tong_doanh_thu();
        $tong_cho_thu       = $this->dashboardModel->dashboard_tong_cho_thu();

        $page_title = 'Tổng quan hệ thống';

        require_once './views/admin/dashboard.php';
    }
}