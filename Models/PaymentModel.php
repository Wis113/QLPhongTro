<?php
class PaymentModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getPaymentSummary() {
        $sql = "SELECT 
                COUNT(id) as tong_giao_dich,
                SUM(CASE WHEN phuong_thuc = 'tien_mat' THEN so_tien ELSE 0 END) as tong_tien_mat,
                SUM(CASE WHEN phuong_thuc = 'chuyen_khoan' THEN so_tien ELSE 0 END) as tong_chuyen_khoan,
                SUM(so_tien) as tong_doanh_thu
                FROM thanh_toan 
                WHERE trang_thai = 'da_xac_nhan'";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

public function getAllPayments($filters = [], $limit = 50) {
    $sql = "SELECT t.*, p.ten_phong, 
                   CONCAT('HD-', DATE_FORMAT(h.ngay_tao, '%Y%m'), '-', h.id) as ma_hd, 
                   nt.ho_ten
            FROM thanh_toan t
            JOIN hoa_don h ON t.hoa_don_id = h.id
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            JOIN phong p ON hd.phong_id = p.id
            LEFT JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
            WHERE t.trang_thai = 'da_xac_nhan'";

    $params = [];

    // Lọc theo Phương thức
    if (!empty($filters['phuong_thuc'])) {
        $sql .= " AND t.phuong_thuc = :phuong_thuc";
        $params[':phuong_thuc'] = $filters['phuong_thuc'];
    }

    // Lọc theo Ngày thanh toán
    if (!empty($filters['ngay_thanh_toan'])) {
        $sql .= " AND DATE(t.ngay_thanh_toan) = :ngay";
        $params[':ngay'] = $filters['ngay_thanh_toan'];
    }

    // Lọc theo Tên phòng
    if (!empty($filters['ten_phong'])) {
        $sql .= " AND p.ten_phong LIKE :ten_phong";
        $params[':ten_phong'] = '%' . $filters['ten_phong'] . '%';
    }

    $sql .= " ORDER BY t.ngay_thanh_toan DESC LIMIT :limit";
    
    $stmt = $this->db->prepare($sql);
    
    // Bind các tham số lọc
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getUnpaidInvoices() {
    $sql = "SELECT h.id, 
                   CONCAT('HD-', DATE_FORMAT(h.ngay_tao, '%y%m%d'), '-', h.id) as ma_hd, 
                   h.tong_tien, p.ten_phong, 
                   (h.tong_tien - IFNULL(SUM(t.so_tien), 0)) as con_lai
            FROM hoa_don h
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            JOIN phong p ON hd.phong_id = p.id
            LEFT JOIN thanh_toan t ON h.id = t.hoa_don_id AND t.trang_thai = 'da_xac_nhan'
            WHERE h.trang_thai != 'da_thanh_toan'
            GROUP BY h.id
            HAVING con_lai > 0";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

    public function ghiNhanThanhToan($data) {
        $sql = "INSERT INTO thanh_toan (hoa_don_id, so_tien, phuong_thuc, ngan_hang, ma_giao_dich, ngay_thanh_toan, anh_bien_lai, ghi_chu, trang_thai) 
                VALUES (:hoa_don_id, :so_tien, :phuong_thuc, :ngan_hang, :ma_giao_dich, :ngay_thanh_toan, :anh_bien_lai, :ghi_chu, 'da_xac_nhan')";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':hoa_don_id'      => $data['hoa_don_id'],
            ':so_tien'         => $data['so_tien'],
            ':phuong_thuc'     => $data['phuong_thuc'],
            ':ngan_hang'       => $data['ngan_hang'],
            ':ma_giao_dich'    => $data['ma_giao_dich'],
            ':ngay_thanh_toan' => $data['ngay_thanh_toan'],
            ':anh_bien_lai'    => $data['anh_bien_lai'],
            ':ghi_chu'         => $data['ghi_chu']
        ]);
    }


public function getTransactionsByInvoice($hoa_don_id) {
    $sql = "SELECT t.*, 
                   p.ten_phong, 
                   nt.ho_ten as ten_nguoi_thue,
                   CONCAT('HD-', DATE_FORMAT(h.ngay_tao, '%Y%m'), '-', h.id) as ma_hd
            FROM thanh_toan t
            JOIN hoa_don h ON t.hoa_don_id = h.id
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            JOIN phong p ON hd.phong_id = p.id
            LEFT JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
            WHERE t.hoa_don_id = ? AND t.trang_thai = 'da_xac_nhan'
            ORDER BY t.ngay_thanh_toan DESC";
            
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$hoa_don_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function getTransactionDetail($thanh_toan_id) {
    $sql = "SELECT t.*, p.ten_phong, nt.ho_ten as ten_nguoi_thue,
                   CONCAT('HD-', DATE_FORMAT(h.ngay_tao, '%Y%m'), '-', h.id) as ma_hd
            FROM thanh_toan t
            JOIN hoa_don h ON t.hoa_don_id = h.id
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            JOIN phong p ON hd.phong_id = p.id
            LEFT JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
            WHERE t.id = ? AND t.trang_thai = 'da_xac_nhan'"; 
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$thanh_toan_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


}