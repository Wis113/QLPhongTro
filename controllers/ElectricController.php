<?php
require_once 'Models/ElectricModel.php';
require_once 'Models/RoomModel.php';
class ElectricController
{
    private $electricModel;

    public function __construct($db)
    {
        $this->electricModel = new ElectricModel($db);
    }

    public function index()
    {
        $thang_nam = $_GET['thang_nam'] ?? date('m/Y');
        $parts = explode('/', $thang_nam);
        $thang = $parts[0];
        $nam = $parts[1];
        $thang_truoc = $thang - 1;
        $nam_truoc = $nam;
        if ($thang == 1) {
            $thang_truoc = 12;
            $nam_truoc = $nam - 1;
        }
        $phong = $_GET['phong'] ?? null;
        $danh_sach = $this->electricModel->getListByMonth($thang, $nam, $phong);
        $danh_sach_thang_truoc = $this->electricModel->getListByMonth($thang_truoc, $nam_truoc, $phong);
        $map_chi_so_cu = [];
        foreach ($danh_sach_thang_truoc as $item) {
            $map_chi_so_cu[$item['hop_dong_id']] = $item['chi_so_dien_moi'];
        }
        require_once 'views/admin/Electric/index.php';
    }

    public function updateElectric()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? '';
            $hop_dong_id = $_POST['hop_dong_id'] ?? '';
            $thang = (int)($_POST['thang'] ?? 0);
            $nam = (int)($_POST['nam'] ?? 0);
            $chi_so_cu = $_POST['chi_so_cu'] ?? 0;
            $chi_so_moi = $_POST['chi_so_moi'] ?? 0;

            if (empty($hop_dong_id) || empty($thang) || empty($nam)) {
                die("Lỗi: Thiếu dữ liệu hợp đồng hoặc thời gian!");
            }

            $thang_truoc = ($thang == 1) ? 12 : $thang - 1;
            $nam_truoc = ($thang == 1) ? $nam - 1 : $nam;


            $hasDataThangTruoc = $this->electricModel->hasData($hop_dong_id, $thang_truoc, $nam_truoc);


            $isClosedThangTruoc = $this->electricModel->isMonthClosed($hop_dong_id, $thang_truoc, $nam_truoc);
            if (!$hasDataThangTruoc) {

                $hasAnyHistory = $this->electricModel->hasAnyHistory($hop_dong_id);

                if ($hasAnyHistory) {
                    $_SESSION['thong_bao'] = "Lỗi: Bạn chưa nhập hóa đơn tháng trước ($thang_truoc/$nam_truoc)!";
                    header("Location: admin.php?controller=electric&action=index&thang_nam=$thang/$nam");
                    exit();
                }
            } elseif (!$isClosedThangTruoc) {
                $_SESSION['thong_bao'] = "Lỗi: Bạn phải chốt hóa đơn tháng trước ($thang_truoc/$nam_truoc) mới được nhập tháng này!";
                header("Location: admin.php?controller=electric&action=index&thang_nam=$thang/$nam");
                exit();
            }

            $success = $this->electricModel->updateElectric($id, $hop_dong_id, $thang, $nam, $chi_so_cu, $chi_so_moi);

            if ($success) {
                $_SESSION['thong_bao'] = "Cập nhật chỉ số điện thành công!";
            } else {
                $_SESSION['thong_bao'] = "Có lỗi xảy ra khi cập nhật!";
            }

            header("Location: admin.php?controller=electric&action=index&thang_nam=$thang/$nam");
            exit();
        }
    }
}
