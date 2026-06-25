<?php
class InvoiceModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    
    public function getActiveContractByRoom($phong_id, $thang, $nam)
    {
        $sql = "SELECT h.*, p.ten_phong, hd.chi_so_dien_moi, hd.chi_so_nuoc_moi, hd.id as hoa_don_id 
            FROM hop_dong h 
            JOIN phong p ON h.phong_id = p.id 
            LEFT JOIN hoa_don hd ON h.id = hd.hop_dong_id AND hd.thang = ? AND hd.nam = ?
            WHERE h.phong_id = ? AND h.trang_thai = 'hieu_luc' LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$thang, $nam, $phong_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            error_log("DEBUG: Không tìm thấy hợp đồng cho phòng $phong_id, tháng $thang, năm $nam");
        } else {
            error_log("DEBUG: Tìm thấy hợp đồng! Hóa đơn ID: " . ($result['hoa_don_id'] ?? 'NULL'));
        }

        return $result ?: null;
    }



    public function getChiSoThangTruoc($hop_dong_id, $thang, $nam)
    {
        $thang_truoc = $thang - 1;
        $nam_truoc = $nam;
        if ($thang == 1) {
            $thang_truoc = 12;
            $nam_truoc = $nam - 1;
        }

        $sql = "SELECT chi_so_dien_moi, chi_so_nuoc_moi 
            FROM hoa_don 
            WHERE hop_dong_id = ? AND thang = ? AND nam = ? 
            LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$hop_dong_id, $thang_truoc, $nam_truoc]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function calculateInvoice($hd, $thang, $nam, $tinh_lai, $han_thanh_toan = null , $ngay_lap = null)
    {
        $dien_moi = $hd['chi_so_dien_moi'] ?? 0;
        $nuoc_moi = $hd['chi_so_nuoc_moi'] ?? 0;

        if ($dien_moi <= 0 || $nuoc_moi <= 0) {
            error_log("DEBUG: Lập hóa đơn thất bại - Chưa nhập chỉ số cho phòng {$hd['ten_phong']}");
            return false;
        }

        $existing_id = $hd['hoa_don_id'] ?? null;
        if (!$existing_id) {
            $existing = $this->getInvoiceByMonth($hd['id'], $thang, $nam);
            $existing_id = $existing['id'] ?? null;
        }
        $chi_so_truoc = $this->getChiSoThangTruoc($hd['id'], $thang, $nam);

        $dien_dau_ky = $chi_so_truoc ? $chi_so_truoc['chi_so_dien_moi'] : ($hd['chi_so_dien_dau_ky'] ?? 0);
        $nuoc_dau_ky = $chi_so_truoc ? $chi_so_truoc['chi_so_nuoc_moi'] : ($hd['chi_so_nuoc_dau_ky'] ?? 0);
        $gia_dien = $this->getServicePrice('Điện');
        $gia_nuoc = $this->getServicePrice('Nước');
        $dv_fixed = $this->getFixedServiceTotal($hd['id']);
        $gia_thue = $hd['gia_thue'] ?? 0;
        $cac_khoan_phi = $this->getPhiPhatSinhChuaTinh($hd['id']);
        $tong_phi_phat_sinh = 0;
        foreach ($cac_khoan_phi as $phi) {
            $tong_phi_phat_sinh += $phi['so_tien'];
        }

        $tien_dien = ($dien_moi - $dien_dau_ky) * $gia_dien;
        $tien_nuoc = ($nuoc_moi - $nuoc_dau_ky) * $gia_nuoc;
        $tong_tien = $gia_thue + $dv_fixed + $tien_dien + $tien_nuoc + $tong_phi_phat_sinh;

        $data = [
            'tong_tien'    => $tong_tien,
            'tien_dien'    => $tien_dien,
            'tien_nuoc'    => $tien_nuoc,
            'tien_dich_vu' => $dv_fixed,
            'tien_phat_sinh' => $tong_phi_phat_sinh,
            'don_gia_dien' => $gia_dien,
            'don_gia_nuoc' => $gia_nuoc,
            'tien_phong'   => $gia_thue,
            'trang_thai'   => 'chua_thanh_toan',
            'han_thanh_toan' => $han_thanh_toan,
         'ngay_tao' => $ngay_lap ?: date('Y-m-d'),
            'chi_so_dien_cu'  => $dien_dau_ky,
            'chi_so_dien_moi' => $dien_moi,
            'chi_so_nuoc_cu'  => $nuoc_dau_ky,
            'chi_so_nuoc_moi' => $nuoc_moi

        ];

        if ($existing_id) {
            $result = $this->updateInvoice($existing_id, $data);
            if ($result) $this->markPhiPhatSinhDaTinh($hd['id'], $existing_id);
            return $result;
        } else {
            $data['hop_dong_id'] = $hd['id'];
            $data['thang'] = $thang;
            $data['nam'] = $nam;
            $result = $this->createInvoice($data);
            if ($result) {
                $new_id = $this->db->lastInsertId();
                $this->markPhiPhatSinhDaTinh($hd['id'], $new_id);
            }
            return $result;
        }
    }
    public function getInvoiceFullDetail($invoice_id)
    {
        $sql = "SELECT h.*, p.ten_phong, nt.ho_ten, nt.ngay_vao
            FROM hoa_don h
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            JOIN phong p ON hd.phong_id = p.id
            LEFT JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id 
            WHERE h.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $invoice_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getFixedServiceTotal($hop_dong_id)
    {
        $sql = "SELECT SUM(d.don_gia * hd.so_luong) as total 
            FROM hop_dong_dich_vu hd 
            JOIN dich_vu d ON hd.dich_vu_id = d.id 
            WHERE hd.hop_dong_id = ? AND d.ten_dich_vu NOT IN ('Điện', 'Nước')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$hop_dong_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    public function getInvoiceByMonth($hop_dong_id, $thang, $nam)
    {
        $sql = "SELECT id FROM hoa_don WHERE hop_dong_id = ? AND thang = ? AND nam = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$hop_dong_id, $thang, $nam]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function createInvoice($data)
    {
        $keys = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO hoa_don ($keys) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(array_values($data));
    }

    public function getInvoiceServices($hop_dong_id)
    {
        $sql = "SELECT d.ten_dich_vu, hd.so_luong, (hd.so_luong * d.don_gia) AS thanh_tien
            FROM hop_dong_dich_vu hd
            JOIN dich_vu d ON hd.dich_vu_id = d.id
            WHERE hd.hop_dong_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$hop_dong_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function updateInvoice($id, $data)
    {
        $fields = "";
        $values = [];
        foreach ($data as $key => $value) {
            $fields .= "$key = ?, ";
            $values[] = $value;
        }
        $fields = rtrim($fields, ", ");
        $values[] = $id;

        $sql = "UPDATE hoa_don SET $fields WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function getAllActiveRooms()
    {
        $sql = "SELECT DISTINCT p.id, p.ten_phong FROM phong p JOIN hop_dong h ON p.id = h.phong_id WHERE h.trang_thai = 'hieu_luc'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getInvoices($filters)
    {
        $sql = "SELECT h.*, p.ten_phong, nt.ho_ten as ten_nguoi_thue 
            FROM hoa_don h 
            JOIN hop_dong hd ON h.hop_dong_id = hd.id 
            JOIN phong p ON hd.phong_id = p.id 
            LEFT JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id 
            WHERE h.trang_thai != 'nhap_lieu' AND h.trang_thai != 'da_huy'";

        $params = [];

        if (!empty($filters['thang'])) {
            $sql .= " AND h.thang = ?";
            $params[] = $filters['thang'];
        }
        if (!empty($filters['nam'])) {
            $sql .= " AND h.nam = ?";
            $params[] = $filters['nam'];
        }
        if (!empty($filters['trang_thai'])) {
            $sql .= " AND h.trang_thai = ?";
            $params[] = $filters['trang_thai'];
        }

        if (!empty($filters['phong'])) {
            $sql .= " AND hd.phong_id = ?";
            $params[] = $filters['phong'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (nt.ho_ten LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
        }
        $sql .= " ORDER BY h.nam DESC, h.thang DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getServicePrice($ten)
    {
        $sql = "SELECT don_gia FROM dich_vu WHERE ten_dich_vu = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ten]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? (float)$res['don_gia'] : 0;
    }

    public function getAllRooms()
    {
        return $this->db->query("SELECT id FROM phong");
    }

    public function getActiveContracts()
    {
        return $this->db->query("SELECT * FROM hop_dong WHERE trang_thai = 'hieu_luc'");
    }
    public function updateStatus($id, $status = 'da_thanh_toan')
    {
        $sql = "UPDATE hoa_don SET trang_thai = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }

    public function updateOverdueInvoices()
{
    $sql = "UPDATE hoa_don 
            SET trang_thai = 'qua_han' 
            WHERE trang_thai = 'chua_thanh_toan' 
            AND han_thanh_toan < CURDATE() 
            AND han_thanh_toan IS NOT NULL";
    
    $stmt = $this->db->prepare($sql);
    return $stmt->execute();
}
    public function deleteInvoice($id)
    {
        $sql = "UPDATE hoa_don SET trang_thai = 'da_huy' WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    public function daTonTaiHoaDon($phong_id, $thang, $nam)
    {
        $sql = "SELECT COUNT(h.id) 
            FROM hoa_don h
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            WHERE hd.phong_id = :phong_id 
            AND h.thang = :thang 
            AND h.nam = :nam 
            AND h.trang_thai != 'da_huy'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'phong_id' => $phong_id,
            'thang'    => $thang,
            'nam'      => $nam
        ]);

        return $stmt->fetchColumn() > 0;
    }
    public function getRoomById($id)
    {
        $sql = "SELECT id, ten_phong FROM phong WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getHoaDonByPhongThangNam($phong_id, $thang, $nam)
    {
        $sql = "SELECT h.* FROM hoa_don h
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            WHERE hd.phong_id = :phong_id 
            AND h.thang = :thang 
            AND h.nam = :nam 
            ORDER BY h.id DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'phong_id' => $phong_id,
            'thang'    => $thang,
            'nam'      => $nam
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ghiNhanThanhToan($data)
    {
        $sql = "INSERT INTO thanh_toan (hoa_don_id, so_tien, phuong_thuc, ngan_hang, ma_giao_dich,ngay_thanh_toan, anh_bien_lai, ghi_chu, trang_thai) 
           VALUES (:hoa_don_id, :so_tien, :phuong_thuc, :ngan_hang, :ma_giao_dich, :ngay_thanh_toan, :anh_bien_lai, :ghi_chu, 'da_xac_nhan')";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':hoa_don_id'      => $data['hoa_don_id'],
            ':so_tien'         => $data['so_tien'],
            ':phuong_thuc'     => $data['phuong_thuc'],
            ':ngan_hang' => $data['ngan_hang'],
            ':ma_giao_dich' => $data['ma_giao_dich'],
            ':ngay_thanh_toan' => $data['ngay_thanh_toan'],
            ':anh_bien_lai'    => $data['anh_bien_lai'] ?? null,
            ':ghi_chu'         => $data['ghi_chu'] ?? null
        ]);
    }

    public function capNhatSoTienDaDong($hoa_don_id)
    {
        $sql = "UPDATE hoa_don 
            SET trang_thai = 'da_thanh_toan' 
            WHERE id = ? AND trang_thai != 'da_huy'";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$hoa_don_id]);
    }
    public function getInvoiceById($id)
    {
        $sql = "SELECT h.*, p.ten_phong 
            FROM hoa_don h
            JOIN hop_dong hd ON h.hop_dong_id = hd.id
            JOIN phong p ON hd.phong_id = p.id
            WHERE h.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   public function getPhiPhatSinhChuaTinh($hop_dong_id)
{
    $sql = "SELECT pps.* FROM phi_phat_sinh pps
            JOIN hop_dong hd ON pps.nguoi_thue_id = hd.nguoi_thue_id
            JOIN su_co sc ON pps.su_co_id = sc.id
            WHERE hd.id = :hop_dong_id 
            AND pps.trang_thai = 'chua_tinh'
            AND sc.ben_chiu_phi = 'nguoi_thue'"; 

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':hop_dong_id' => $hop_dong_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function markPhiPhatSinhDaTinh($hop_dong_id, $hoa_don_id)
    {
        $sql = "UPDATE phi_phat_sinh pps
            JOIN hop_dong hd ON pps.nguoi_thue_id = hd.nguoi_thue_id
            SET pps.trang_thai = 'da_tinh', pps.hoa_don_id = :hoa_don_id
            WHERE hd.id = :hop_dong_id 
            AND pps.trang_thai = 'chua_tinh'";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':hoa_don_id' => $hoa_don_id,
            ':hop_dong_id' => $hop_dong_id
        ]);
    }

    public function getChiTietPhiPhatSinhTheoHoaDon($hoa_don_id)
    {
        $sql = "SELECT mo_ta, so_tien FROM phi_phat_sinh WHERE hoa_don_id = :hoa_don_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':hoa_don_id' => $hoa_don_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getThongKe()
    {
        $sql = "SELECT 
                COUNT(*) as tong_hoa_don,
                SUM(CASE WHEN trang_thai = 'chua_thanh_toan' THEN 1 ELSE 0 END) as chua_thanh_toan,
                SUM(CASE WHEN han_thanh_toan < CURDATE() AND trang_thai = 'chua_thanh_toan' THEN 1 ELSE 0 END) as qua_han,
                SUM(CASE WHEN trang_thai = 'da_thanh_toan' THEN tong_tien ELSE 0 END) as tong_doanh_thu
            FROM hoa_don 
            WHERE trang_thai != 'da_huy'";

        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }


public function getInvoiceFullDetailForUser($id, $userId) {
   $query = "SELECT h.*, p.ten_phong, nt.ho_ten 
              FROM hoa_don h
              JOIN hop_dong hd ON h.hop_dong_id = hd.id
              JOIN phong p ON hd.phong_id = p.id
              JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
              WHERE h.id = ? AND nt.tai_khoan_id = ?";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$id, $userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getLichSuHoaDonByUser($userId, $currentInvoiceId) {
    $query = "SELECT hd.* FROM hoa_don hd 
              JOIN hop_dong h ON hd.hop_dong_id = h.id 
              JOIN nguoi_thue nt ON h.nguoi_thue_id = nt.id
              WHERE nt.tai_khoan_id = ? AND hd.id != ?
              ORDER BY hd.nam DESC, hd.thang DESC";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$userId, $currentInvoiceId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
