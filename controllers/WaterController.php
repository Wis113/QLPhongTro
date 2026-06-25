<?php
require_once 'Models/WaterModel.php';

class WaterController
{
    private $waterModel;
    public function __construct($db)
    {
        $this->waterModel = new WaterModel($db);
    }

    public function index()
    {
        $thang_nam = $_GET['thang_nam'] ?? date('m/Y');
        $parts = explode('/', $thang_nam);
        $thang = $parts[0];
        $nam = $parts[1];
        $phong = $_GET['phong'] ?? null;
        $danh_sach = $this->waterModel->getListByMonth($thang, $nam, $phong);
        require_once 'views/admin/Water/index.php';
    }

    public function updateWater()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? null;
            $hop_dong_id = $_POST['hop_dong_id'];
            $thang = (int)$_POST['thang'];
            $nam = (int)$_POST['nam'];
            $chi_so_cu = (float)($_POST['chi_so_nuoc_cu'] ?? 0);
            $chi_so_moi = (float)($_POST['chi_so_nuoc_moi'] ?? 0);
            $thang_truoc = ($thang == 1) ? 12 : $thang - 1;
            $nam_truoc = ($thang == 1) ? $nam - 1 : $nam;
            $hasDataThangTruoc = $this->waterModel->hasData($hop_dong_id, $thang_truoc, $nam_truoc);
            $isClosedThangTruoc = $this->waterModel->isMonthClosed($hop_dong_id, $thang_truoc, $nam_truoc);
            $hasAnyHistory = $this->waterModel->hasAnyHistory($hop_dong_id); 
            if ($hasAnyHistory) {
                if (!$hasDataThangTruoc) {
                    $_SESSION['thong_bao_nuoc'] = "Lỗi: Bạn chưa nhập dữ liệu tháng trước ($thang_truoc/$nam_truoc)!";
                    header("Location: admin.php?controller=water&action=index&thang_nam=$thang/$nam");
                    exit();
                }
                if (!$isClosedThangTruoc) {
                    $_SESSION['thong_bao_nuoc'] = "Lỗi: Bạn phải chốt hóa đơn tháng trước ($thang_truoc/$nam_truoc) mới được nhập tiếp!";
                    header("Location: admin.php?controller=water&action=index&thang_nam=$thang/$nam");
                    exit();
                }
            }
            $success = $this->waterModel->saveWater($id, $hop_dong_id, $thang, $nam, $chi_so_cu, $chi_so_moi);
            if ($success) {
                $_SESSION['thong_bao_nuoc'] = "Cập nhật chỉ số nước thành công!";
            } else {
                $_SESSION['thong_bao_nuoc'] = "Có lỗi xảy ra, vui lòng thử lại!";
            }
            header("Location: admin.php?controller=water&action=index&thang_nam=" . $thang . "/" . $nam);
            exit();
        }
    }
}
