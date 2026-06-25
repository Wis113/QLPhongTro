<?php
require '../vendor/autoload.php';
require '../config/database.php'; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$hoa_don_id = $_POST['hoa_don_id']; 

$sql = "SELECT nt.ho_ten, tk.email, hd.tong_tien, hd.han_thanh_toan, p.ten_phong
        FROM hoa_don hd
        JOIN hop_dong h ON hd.hop_dong_id = h.id
        JOIN nguoi_thue nt ON h.nguoi_thue_id = nt.id
        JOIN tai_khoan tk ON nt.tai_khoan_id = tk.id 
        JOIN phong p ON h.phong_id = p.id
        WHERE hd.id = :hoa_don_id";

$database = new Database();
$conn = $database->getConnection();
$stmt = $conn->prepare($sql);
$stmt->execute(['hoa_don_id' => $hoa_don_id]); 
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy dữ liệu hóa đơn.']);
    exit();
}

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'anhdungt602@gmail.com'; 
    $mail->Password = 'muznmdatmchyxwzn'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    $thang = date('m'); 
    $nam = date('Y');
    $ten_phong = $data['ten_phong'] ?? 'Phòng của bạn';
    
    $ngay_han_db = $data['han_thanh_toan'];
    $ngay_hien_thi = !empty($ngay_han_db) ? (new DateTime($ngay_han_db))->format('d/m/Y') : "Liên hệ trực tiếp";

    $mail->setFrom('anhdungt602@gmail.com', 'WebsiteNhaTro');
    $mail->addAddress($data['email'], $data['ho_ten']);
    $mail->isHTML(true);
    $mail->Subject = "[Nhà Trọ] Thông báo hóa đơn tiền nhà Tháng $thang/$nam - $ten_phong";
    
    $token = base64_encode($hoa_don_id); 
    $previewUrl = "https://straddle-recycler-frosted.ngrok-free.dev/QLPHONGTRO/admin.php?controller=invoice&action=viewPublic&token=" . $token;

    $mail->Body = "
        <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <h2 style='color: #0056b3;'>Xin chào {$data['ho_ten']},</h2>
            <p>Hệ thống xin gửi đến bạn thông tin hóa đơn tháng $thang/$nam.</p>
            <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 5px solid #007bff; margin: 20px 0;'>
               Số tiền cần thanh toán: <b style='font-size: 1.2em; color: #d9534f;'>" . number_format($data['tong_tien']) . " VNĐ</b>
               <p>Hạn thanh toán: Trước ngày <strong>$ngay_hien_thi</strong></p>
            </div>
            <a href='$previewUrl' 
               style='display: inline-block; background: #007bff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 25px; font-weight: bold;'>
               📄 Xem chi tiết hóa đơn
            </a>
            <p style='margin-top: 30px; color: #555;'>
                Nếu có thắc mắc, vui lòng liên hệ: <strong>Hotline/Zalo: 0334.478.789</strong>
            </p>
        </div>
    ";

    $mail->send();
    echo json_encode(['status' => 'success', 'message' => 'Hóa đơn đã được gửi đến ' . $data['ho_ten']]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Lỗi gửi mail: ' . $mail->ErrorInfo]);
}