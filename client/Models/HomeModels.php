<?php

class HomeModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getPhongDangThue($taiKhoanId)
    {
        $query = "SELECT p.* FROM phong p 
                  JOIN hop_dong h ON p.id = h.phong_id 
                  JOIN nguoi_thue nt ON h.nguoi_thue_id = nt.id
                  WHERE nt.tai_khoan_id = ? AND h.trang_thai = 'hieu_luc'";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$taiKhoanId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSoLuongThanhVien($hopDongId)
{
    $query = "SELECT COUNT(*) as tong_thanh_vien 
              FROM hop_dong_thanh_vien 
              WHERE hop_dong_id = ?";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$hopDongId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['tong_thanh_vien'] ?? 0;
}

public function getSoLuongXe($hopDongId)
{
    $query = "SELECT so_luong 
              FROM hop_dong_dich_vu 
              WHERE hop_dong_id = ? AND dich_vu_id = 3";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$hopDongId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $result['so_luong'] ?? 0;
}
    public function getHopDongDangThue($taiKhoanId)
    {
        $query = "SELECT h.* FROM hop_dong h
                  JOIN nguoi_thue nt ON h.nguoi_thue_id = nt.id
                  WHERE nt.tai_khoan_id = ? AND h.trang_thai = 'hieu_luc'";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$taiKhoanId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


     public function getHopDongChiTiet($taiKhoanId)
    {
        $query = "SELECT hd.*, 
                         p.ten_phong, 
                         p.so_nguoi_toi_da,
                         nt.ho_ten, 
                         nt.so_dien_thoai,
                         nt.cccd,
                         nt.dia_chi
                  FROM hop_dong hd
                  JOIN phong p ON hd.phong_id = p.id
                  JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
                  WHERE nt.tai_khoan_id = ? 
                  ORDER BY hd.id DESC LIMIT 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$taiKhoanId]);
        $hd = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($hd) {
            $sql_tv = "SELECT hdtv.nguoi_thue_id, nt.ho_ten, nt.cccd, nt.so_dien_thoai, nt.dia_chi
                       FROM hop_dong_thanh_vien hdtv
                       JOIN nguoi_thue nt ON hdtv.nguoi_thue_id = nt.id
                       WHERE hdtv.hop_dong_id = ?";
            $stmt_tv = $this->db->prepare($sql_tv);
            $stmt_tv->execute([$hd['id']]);
            $hd['thanh_vien'] = $stmt_tv->fetchAll(PDO::FETCH_ASSOC);
        }

        return $hd;
    }
public function getHoaDonChuaThanhToan($taiKhoanId)
{
$query = "SELECT hd.*, nt.ho_ten, p.ten_phong
              FROM hoa_don hd 
              JOIN hop_dong h ON hd.hop_dong_id = h.id 
              JOIN nguoi_thue nt ON h.nguoi_thue_id = nt.id
              JOIN phong p ON h.phong_id = p.id
              WHERE nt.tai_khoan_id = ? AND (hd.trang_thai = 'chua_thanh_toan' OR hd.trang_thai = 'qua_han')
              ORDER BY hd.id DESC LIMIT 1";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$taiKhoanId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
