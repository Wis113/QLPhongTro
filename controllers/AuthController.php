<?php
require_once __DIR__ . '/../Models/UserModel.php';

class AuthController
{
    private $userModel;
    private $db;

    public function __construct($dbConnection)
    {
        $this->db = $dbConnection;
        $this->userModel = new UserModel($dbConnection);
    }

    public function index()
    {
        if (!empty($_SESSION['user_id'])) {
            header("Location: admin.php?controller=room&action=index");
            exit();
        }

        $viewPath = __DIR__ . '/../views/admin/auth/login.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Lỗi: Không tìm thấy file login.php tại đường dẫn: " . $viewPath);
        }
    }

   public function login() {
        header('Content-Type: application/json; charset=utf-8');

        $du_lieu = json_decode(file_get_contents('php://input'), true);
        $email   = trim($du_lieu['login'] ?? '');
        $mat_khau = trim($du_lieu['password'] ?? '');

        if ($email === '' || $mat_khau === '') {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin.']);
        exit();
        }

        $user = $this->userModel->user_lay_theo_email($email);
            if (!$user || !password_verify($mat_khau, $user['mat_khau'])) {
            echo json_encode(['success' => false, 'message' => 'Sai tài khoản hoặc mật khẩu!']);
            exit();
            }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['ten_tk']; 
        $_SESSION['user_role'] = $user['vai_tro'];

        $redirectUrl = ($user['vai_tro'] === 'admin' || $user['vai_tro'] === 'chu_tro') 
            ? 'admin.php?controller=dashboard' 
            : 'admin.php?controller=home&action=index';

        $yeuCauNhapThongTin = ($user['vai_tro'] === 'nguoi_thue' && !$this->userModel->user_da_co_ho_so_thue($user['id'])) ? true : false;
        
        if ($yeuCauNhapThongTin) {
            $_SESSION['BAT_BUOC_NHAP_HO_SO'] = true;
        } else {
            if ($user['vai_tro'] === 'nguoi_thue') {
                $thong_tin_thue = $this->userModel->layThongTinNguoiThue($user['id']);
                $_SESSION['phong_id'] = $thong_tin_thue['phong_id'] ?? null;
                $_SESSION['nguoi_thue_id'] = $thong_tin_thue['id'] ?? null;
            }
            unset($_SESSION['BAT_BUOC_NHAP_HO_SO']);
        }

        echo json_encode([
            'success' => true, 
            'redirect' => $redirectUrl,
            'yeu_cau_nhap_thong_tin' => $yeuCauNhapThongTin
        ]);
        exit();
    }

    public function register()
    {
        header('Content-Type: application/json; charset=utf-8');

        $du_lieu = json_decode(file_get_contents('php://input'), true);

        $ho_ten     = trim($du_lieu['full_name'] ?? '');
        $dien_thoai = trim($du_lieu['phone'] ?? '');
        $email      = trim($du_lieu['email'] ?? '');
        $mat_khau   = $du_lieu['password'] ?? '';
        $xac_nhan   = $du_lieu['confirmPassword'] ?? '';

        if (!$ho_ten || !$dien_thoai || !$email || !$mat_khau || !$xac_nhan) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin đăng ký.']);
            exit();
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Định dạng Email không hợp lệ.']);
            exit();
        }
        if (!preg_match('/^[0-9]{9,11}$/', $dien_thoai)) {
            echo json_encode(['success' => false, 'message' => 'Số điện thoại không hợp lệ (Yêu cầu từ 9 đến 11 chữ số).']);
            exit();
        }
        if (strlen($mat_khau) < 6) {
            echo json_encode(['success' => false, 'message' => 'Mật khẩu phải có độ dài từ 6 ký tự trở lên.']);
            exit();
        }
        if ($mat_khau !== $xac_nhan) {
            echo json_encode(['success' => false, 'message' => 'Mật khẩu xác nhận nhập lại không trùng khớp.']);
            exit();
        }

        if ($this->userModel->user_email_ton_tai($email)) {
            echo json_encode(['success' => false, 'message' => 'Địa chỉ Email này đã có người sử dụng.']);
            exit();
        }
        if ($this->userModel->user_so_dien_thoai_ton_tai($dien_thoai)) {
            echo json_encode(['success' => false, 'message' => 'Số điện thoại này đã có người sử dụng.']);
            exit();
        }

        $thanh_cong = $this->userModel->user_tao_moi([
            'ten_tk' => $ho_ten,
            'so_dien_thoai' => $dien_thoai,
            'email'         => $email,
            'mat_khau'      => $mat_khau,
            'vai_tro'       => 'nguoi_thue'
        ]);

        if ($thanh_cong) {
            echo json_encode(['success' => true, 'message' => 'Đăng ký tài khoản thành công! Hãy chuyển sang Đăng nhập.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra trong quá trình ghi dữ liệu, vui lòng thử lại sau.']);
        }
        exit();
    }

    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        session_destroy();
        header("Location: admin.php?controller=auth&action=index");
        exit();
    }
}
