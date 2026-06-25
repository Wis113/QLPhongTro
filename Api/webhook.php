<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/config/database.php'; 

$input = file_get_contents("php://input");
$data = json_decode($input, true);

file_put_contents('webhook_log.txt', print_r($data, true), FILE_APPEND);

if (!empty($data['data']) && isset($data['code']) && $data['code'] == '00') {
    
 $orderCode = $data['data']['orderCode']; 
    $amount = $data['data']['amount'];
    
    $bankId = $data['data']['counterAccountBankId'] ?? '';
    $bankName = $data['data']['counterAccountBankName'] ?? '';

    if (!empty(trim($bankName))) {
        $bankCode = $bankName;
    } else if (!empty($bankId)) {
        $bankCode = getBankNameByCode($bankId);
    } else {
        $bankCode = "Chuyển khoản";
    }
    
    $transactionId = $data['data']['reference'] ?? 'N/A';
    
    $database = new Database();
    $pdo = $database->getConnection();
    
    $update = $pdo->prepare("UPDATE hoa_don SET trang_thai = 'da_thanh_toan' WHERE id = ?");
    $result = $update->execute([$orderCode]);
    
    if ($result) {
        $insert = $pdo->prepare("
            INSERT INTO thanh_toan (hoa_don_id, so_tien, phuong_thuc, ngan_hang, ma_giao_dich, trang_thai) 
            VALUES (?, ?, 'chuyen_khoan', ?, ?, 'da_xac_nhan')
        ");
        $insert->execute([$orderCode, $amount, $bankCode, $transactionId]);
        
        file_put_contents('webhook_log.txt', "ĐÃ CẬP NHẬT HÓA ĐƠN VÀ LƯU THANH TOÁN: " . $orderCode . PHP_EOL, FILE_APPEND);
    } else {
        file_put_contents('webhook_log.txt', "LỖI UPDATE HÓA ĐƠN: " . $orderCode . PHP_EOL, FILE_APPEND);
    }
} else {
    file_put_contents('webhook_log.txt', "Webhook nhận được nhưng không thỏa mãn điều kiện" . PHP_EOL, FILE_APPEND);
}

http_response_code(200);
echo json_encode(['status' => 'success']);
function getBankNameByCode($code) {
    $banks = [
        '01203001' => 'Vietcombank',
        '970415'   => 'VietinBank',
        '970405'   => 'Agribank',
        '970422'   => 'MB Bank',
        '970436'   => 'Vietcombank',
        '970448'   => 'BIDV',
        '970403'   => 'Sacombank',
        '970432'   => 'VPBank',
        '970416'   => 'ACB',
        '970423'   => 'TPBank',
        '970431'   => 'Eximbank',
        '970443'   => 'SHB',
        '970418'   => 'BIDV',
    ];
    return $banks[$code] ?? "NH (" . $code . ")";
}
?>
