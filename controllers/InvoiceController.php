
<?php

require_once 'Models/InvoiceModel.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceController
{
    private $db;
    private $model;
    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new InvoiceModel($db);
    }
    public function index()
    {
        $this->model->updateOverdueInvoices();
        $filters = [
            'thang'      => $_GET['thang'] ?? '',
            'nam'        => $_GET['nam'] ?? '',
            'trang_thai' => $_GET['trang_thai'] ?? '',
            'search'     => $_GET['search'] ?? '',
            'phong'      => $_GET['phong'] ?? '',
        ];
        $danh_sach_hoa_don = $this->model->getInvoices($filters);
        $thong_ke = $this->model->getThongKe();
        $phong_co_hop_dong = $this->model->getAllActiveRooms();
        require_once 'views/admin/Invoice/index.php';
    }

    public function viewInvoice()
    {
        $id = $_GET['id'] ?? 0;
        $invoice = $this->model->getInvoiceFullDetail($id);
        if ($invoice) {
            $invoice['dich_vu'] = $this->model->getInvoiceServices($invoice['hop_dong_id']);
            $invoice['phi_phat_sinh'] = $this->model->getChiTietPhiPhatSinhTheoHoaDon($id);
            require_once 'views/admin/Invoice/preview.php';
        } else {
            $_SESSION['thong_bao'] = "Không tìm thấy hóa đơn!";
            header("Location: admin.php?controller=invoice&action=index");
        }
        exit();
    }


    public function generateAll()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        $ngay_lap = $_POST['ngay_lap'] ?? date('Y-m-d');
        $phong_id = $_POST['phong_id'] ?? 'all';
        $tinh_lai = isset($_POST['tinh_lai']);
        $parts = explode('-', $ngay_lap);
        $nam = $parts[0] ?? date('Y');
        $thang = $parts[1] ?? date('m');
        $han_thanh_toan = $_POST['han_thanh_toan'] ?? null;
        if ($han_thanh_toan && strtotime($han_thanh_toan) <= strtotime($ngay_lap)) {
            $_SESSION['thong_bao'] = "Lỗi: Hạn thanh toán không hợp lệ";
            $_SESSION['loai_thong_bao'] = 'alert-danger';
            header("Location: admin.php?controller=invoice&action=index");
            exit();
        }
        if ($phong_id == 'all') {
            $rooms = $this->model->getAllActiveRooms();
        } else {
            $rooms = [$this->model->getRoomById($phong_id)];
        }
        $thanh_cong = 0;
        $that_bai = [];
        foreach ($rooms as $room) {
            $hd_check = $this->model->getHoaDonByPhongThangNam($room['id'], $thang, $nam);

            if ($hd_check) {
                if ($hd_check['trang_thai'] !== 'nhap_lieu' && $hd_check['trang_thai'] !== 'da_huy') {
                    $that_bai[] = $room['ten_phong'] . " (Đã có hóa đơn chính thức)";
                    continue;
                }
                if ($hd_check['trang_thai'] === 'nhap_lieu') {
                    if (
                        empty($hd_check['chi_so_dien_moi']) || empty($hd_check['chi_so_nuoc_moi']) ||
                        $hd_check['chi_so_dien_moi'] <= 0 || $hd_check['chi_so_nuoc_moi'] <= 0
                    ) {
                        $that_bai[] = $room['ten_phong'] . " (Chưa nhập chỉ số điện nước)";
                        continue;
                    }
                }
            }
            $hd = $this->model->getActiveContractByRoom($room['id'], $thang, $nam);

            if (!$hd) {
                $that_bai[] = $room['ten_phong'] . " (Không có hợp đồng hiệu lực)";
                continue;
            }

           if ($this->model->calculateInvoice($hd, $thang, $nam, $tinh_lai, $han_thanh_toan, $ngay_lap)) {
                $thanh_cong++;
            } 
        }

        $_SESSION['thong_bao'] = "Đã lập thành công $thanh_cong hóa đơn.";
        $_SESSION['danh_sach_loi'] = $that_bai;
        $_SESSION['loai_thong_bao'] = (!empty($that_bai)) ? 'alert-warning' : 'alert-success';

        header("Location: admin.php?controller=invoice&action=index");
        exit();
    }


    public function updateStatus($id)
    {

        $this->model->updateStatus($id, 'da_thanh_toan');
        header("Location: admin.php?controller=invoice&action=index");
    }

    public function delete($id)
    {
        $this->model->deleteInvoice($id);
        header("Location: admin.php?controller=invoice&action=index");
    }

    public function savePayment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $hoa_don_id = $_POST['hoa_don_id'];
        $so_tien    = (float)$_POST['so_tien'];
        $phuong_thuc = $_POST['phuong_thuc'];
        $ghi_chu    = $_POST['ghi_chu'] ?? '';


        $anh_bien_lai = null;
        if (!empty($_FILES['anh_bien_lai']['name'])) {
            $upload_dir = 'uploads/bien_lai/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $anh_bien_lai = $upload_dir . time() . '_' . basename($_FILES['anh_bien_lai']['name']);
            move_uploaded_file($_FILES['anh_bien_lai']['tmp_name'], $anh_bien_lai);
        }
        $data = [
            'hoa_don_id'   => $hoa_don_id,
            'so_tien'      => $so_tien,
            'phuong_thuc'  => $phuong_thuc,
            'ngan_hang'        => !empty($_POST['bank_name']) ? $_POST['bank_name'] : NULL,
            'ma_giao_dich'     => !empty($_POST['transaction_code']) ? $_POST['transaction_code'] : NULL,
            'ngay_thanh_toan'  => $_POST['ngay_thanh_toan'],
            'anh_bien_lai' => $anh_bien_lai,
            'ghi_chu'      => $ghi_chu,

        ];
        if ($this->model->ghiNhanThanhToan($data)) {

            $this->model->capNhatSoTienDaDong($hoa_don_id);

            $_SESSION['thong_bao'] = "Ghi nhận thanh toán thành công!";
            $_SESSION['loai_thong_bao'] = "alert-success";
        } else {
            $_SESSION['thong_bao'] = "Có lỗi xảy ra khi lưu thanh toán!";
            $_SESSION['loai_thong_bao'] = "alert-danger";
        }
        header("Location: admin.php?controller=invoice&action=index");
        exit();
    }

    public function exportPdf($id)
    {
        $invoice = $this->model->getInvoiceById($id);
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $path = $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/public/assets/images/my_qr_code1.png';
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64_img = 'data:image/' . $type . ';base64,' . base64_encode($data);
        ob_start();
        include 'views/admin/Invoice/preview.php';
        $html = ob_get_clean();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Hoa_Don_" . $invoice['ten_phong'] . ".pdf");
    }

   
    // Thêm phương thức này vào InvoiceController
public function viewPublic()
{
    $token = $_GET['token'] ?? '';
    $id = base64_decode($token);

    if (!is_numeric($id)) {
        die("Đường dẫn không hợp lệ.");
    }

    $invoice = $this->model->getInvoiceFullDetail($id); 

    if ($invoice) {
        $invoice['dich_vu'] = $this->model->getInvoiceServices($invoice['hop_dong_id']);
        $invoice['phi_phat_sinh'] = $this->model->getChiTietPhiPhatSinhTheoHoaDon($id);
        $is_public = true;
        include 'views/admin/Invoice/preview.php';
    } else {
        echo "Hóa đơn không tồn tại.";
    }
    exit();
}

}
