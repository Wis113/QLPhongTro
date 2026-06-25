
<?php
header('Content-Type: application/json');
require '../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$baseOrderId = isset($input['orderCode']) ? (int)$input['orderCode'] : 0;

if ($baseOrderId === 0) {
    echo json_encode(['code' => 'error', 'desc' => 'Không tìm thấy hóa đơn']);
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$stmt = $conn->prepare("
   SELECT p.ten_phong, h.tong_tien, h.id, h.trang_thai, h.duong_dan_thanh_toan, h.tien_phat_sinh, h.han_thanh_toan
    FROM phong p 
    JOIN hop_dong hd ON p.id = hd.phong_id 
    JOIN hoa_don h ON hd.id = h.hop_dong_id 
    WHERE h.id = :id
");
$stmt->execute(['id' => $baseOrderId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo json_encode(['code' => 'error', 'desc' => 'Không tìm thấy dữ liệu hóa đơn']);
    exit();
}

if ($row['trang_thai'] === 'da_thanh_toan') {
    echo json_encode(['code' => 'error', 'desc' => 'Hóa đơn này đã được thanh toán thành công']);
    exit();
}

if (!empty($row['duong_dan_thanh_toan']) && $row['trang_thai'] !== 'da_thanh_toan') {
    echo json_encode(['code' => '00', 'data' => ['checkoutUrl' => $row['duong_dan_thanh_toan']]]);
    exit();
}

$ngay_hien_tai = new DateTime();
$han_thanh_toan_val = !empty($row['han_thanh_toan']) ? $row['han_thanh_toan'] : date('Y-m-d');
$han_thanh_toan = new DateTime($han_thanh_toan_val);
$so_ngay_tre = 0;
$phi_phat = 0;


if ($ngay_hien_tai > $han_thanh_toan) {
    $diff = $ngay_hien_tai->diff($han_thanh_toan);
    $so_ngay_tre = $diff->days; 
}

if ($so_ngay_tre >= 1) {
    $phi_phat = 100000; 
}

$total_amount_to_pay = (int)$row['tong_tien'] + (int)$phi_phat;

$orderCode = (int)$row['id'];
$amount = $total_amount_to_pay; 
$description = $row['ten_phong'] . " HD" . date("m/Y");
if ($phi_phat > 0) {
    $check = $conn->prepare("SELECT id FROM phi_phat_qua_han WHERE hoa_don_id = ? AND mo_ta = 'Phạt quá hạn thanh toán'");
    $check->execute([$baseOrderId]);
    
    if (!$check->fetch()) {
        $insertPhat = $conn->prepare("
            INSERT INTO phi_phat_qua_han (hoa_don_id, so_tien, mo_ta) 
            VALUES (?, ?, 'Phạt quá hạn thanh toán')
        ");
        $insertPhat->execute([$baseOrderId, $phi_phat]);
        
        $updateHoaDon = $conn->prepare("UPDATE hoa_don SET tien_phat_sinh = COALESCE(tien_phat_sinh, 0) + ? WHERE id = ?");
        $updateHoaDon->execute([$phi_phat, $baseOrderId]);
    }
}
$signatureData = [
    "amount" => $amount,
    "cancelUrl" => "http://localhost:8080/QLPHONGTRO/cancel.php",
    "description" => $description,
    "orderCode" => $orderCode,
    "returnUrl" => "http://localhost:8080/QLPHONGTRO/success.php"
];
ksort($signatureData);

$dataString = "";
foreach ($signatureData as $key => $value) {
    $dataString .= $key . "=" . $value . "&";
}
$dataString = rtrim($dataString, "&");
$checksumKey = "ff3d81732bf7ddf1fa6a34d3be8fd7d551592d12b169ee6128cfb3fd99ff2d07";
$signature = hash_hmac("sha256", $dataString, $checksumKey);

$data = $signatureData;
$data['signature'] = $signature;
$data['items'] = [["name" => $description, "quantity" => 1, "price" => $amount]];

$ch = curl_init('https://api-merchant.payos.vn/v2/payment-requests');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'x-client-id: ff312073-4094-4587-a99b-16f35859a477', 'x-api-key: 33a045a4-1bf8-436a-9b93-784dd792b6b3']);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
if (isset($result['code']) && $result['code'] == '00') {
    $update = $conn->prepare("UPDATE hoa_don SET duong_dan_thanh_toan = ? WHERE id = ?");
    $update->execute([$result['data']['checkoutUrl'], $orderCode]);
}

echo $response;
?>