<?php
require_once 'Models/PaymentModel.php';

class PaymentController
{
    private $db;
    private $paymentModel;
    public function __construct($db)
    {
        $this->db = $db;
        $this->paymentModel = new PaymentModel($db);
    }
    public function index()
    {

    $filters = [
        'phuong_thuc'      => $_GET['phuong_thuc'] ?? '',
        'ngay_thanh_toan'  => $_GET['ngay_thanh_toan'] ?? '',
        'ten_phong'        => $_GET['ten_phong'] ?? ''
    ];
        $summary = $this->paymentModel->getPaymentSummary();
     $payments = $this->paymentModel->getAllPayments($filters);
        require_once 'views/admin/Payment/index.php';
    }
    public function create()
    {
        $unpaidInvoices = $this->paymentModel->getUnpaidInvoices();
        require_once 'views/admin/Payment/create.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        $data = [
            'hoa_don_id'       => $_POST['hoa_don_id'],
            'so_tien'          => (float)$_POST['so_tien'],
            'phuong_thuc'      => $_POST['phuong_thuc'],
            'ngan_hang'        => $_POST['bank_name'] ?? NULL,
            'ma_giao_dich'     => $_POST['transaction_code'] ?? NULL,
            'ngay_thanh_toan'  => $_POST['ngay_thanh_toan'],
            'ghi_chu'          => $_POST['ghi_chu'] ?? '',
            'anh_bien_lai'     => $this->handleFileUpload() 
        ];

        if ($this->paymentModel->ghiNhanThanhToan($data)) {
            require_once 'Models/InvoiceModel.php';
            $invoiceModel = new InvoiceModel($this->db);
            $invoiceModel->capNhatSoTienDaDong($data['hoa_don_id']);
            $_SESSION['thong_bao'] = "Ghi nhận giao dịch thành công!";
        }
        header("Location: admin.php?controller=payment&action=index");
        exit();
    }

    private function handleFileUpload()
    {
        if (!empty($_FILES['anh_bien_lai']['name'])) {
            $path = 'uploads/bien_lai/' . time() . '_' . basename($_FILES['anh_bien_lai']['name']);
            move_uploaded_file($_FILES['anh_bien_lai']['tmp_name'], $path);
            return $path;
        }
        return null;
    }

    public function getPaymentDetails()
    {
        if (!isset($_GET['hoa_don_id'])) {
            echo "Không tìm thấy hóa đơn.";
            return;
        }
        $hoa_don_id = $_GET['hoa_don_id'];
        $danh_sach_thanh_toan = $this->paymentModel->getTransactionsByInvoice($hoa_don_id);
        require_once 'views/admin/Payment/detail_modal_content.php';
    }
}
