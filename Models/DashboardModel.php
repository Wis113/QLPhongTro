<?php
class DashboardModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function dashboard_thong_ke_phong() {
        $sql = "SELECT 
                    COUNT(*) as tong_phong,
                    SUM(CASE WHEN trang_thai = 'trong'    THEN 1 ELSE 0 END) as phong_trong,
                    SUM(CASE WHEN trang_thai = 'da_thue'  THEN 1 ELSE 0 END) as phong_da_thue,
                    SUM(CASE WHEN trang_thai = 'bao_tri'  THEN 1 ELSE 0 END) as phong_bao_tri
                FROM phong";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function dashboard_tong_khach_thue() {
        $sql = "SELECT COUNT(DISTINCT nguoi_thue_id) as tong_khach
                FROM hop_dong
                WHERE trang_thai = 'hieu_luc'";
        return (int)$this->db->query($sql)->fetchColumn();
    }

    public function dashboard_doanh_thu_thang_nay() {
        $thang = (int)date('m');
        $nam   = (int)date('Y');
        $sql = "SELECT COALESCE(SUM(tong_tien), 0) as doanh_thu
                FROM hoa_don
                WHERE thang = :thang AND nam = :nam
                  AND trang_thai = 'da_thanh_toan'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':thang' => $thang, ':nam' => $nam]);
        return (float)$stmt->fetchColumn();
    }

    public function dashboard_hoa_don_chua_thanh_toan() {
        $thang = (int)date('m');
        $nam   = (int)date('Y');
        $sql = "SELECT COUNT(*) FROM hoa_don
                WHERE trang_thai IN ('chua_thanh_toan','cho_xac_nhan')
                  AND thang = :thang AND nam = :nam";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':thang' => $thang, ':nam' => $nam]);
        return (int)$stmt->fetchColumn();
    }

    public function dashboard_hop_dong_sap_het_han() {
        $sql = "SELECT COUNT(*) FROM hop_dong
                WHERE trang_thai = 'hieu_luc'
                  AND ngay_ket_thuc IS NOT NULL
                  AND ngay_ket_thuc BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
        return (int)$this->db->query($sql)->fetchColumn();
    }

    public function dashboard_doanh_thu_6_thang() {
        $sql = "SELECT 
                    thang, nam,
                    COALESCE(SUM(tong_tien), 0) as tong
                FROM hoa_don
                WHERE trang_thai != 'nhap_lieu'
                  AND (nam * 100 + thang) >= (YEAR(CURDATE()) * 100 + MONTH(CURDATE()) - 5)
                  AND (nam * 100 + thang) <= (YEAR(CURDATE()) * 100 + MONTH(CURDATE()))
                GROUP BY nam, thang
                ORDER BY nam ASC, thang ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function dashboard_hoa_don_gan_nhat() {
        $sql = "SELECT hd.id, hd.thang, hd.nam, hd.tong_tien, hd.trang_thai,
                       p.ten_phong, nt.ho_ten
                FROM hoa_don hd
                JOIN hop_dong hp ON hp.id = hd.hop_dong_id
                JOIN phong p     ON p.id  = hp.phong_id
                JOIN nguoi_thue nt ON nt.id = hp.nguoi_thue_id
                WHERE hd.trang_thai IN ('chua_thanh_toan','cho_xac_nhan')
                ORDER BY hd.ngay_tao DESC
                LIMIT 5";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function dashboard_hop_dong_hieu_luc() {
        $sql = "SELECT hp.id, hp.ngay_bat_dau, hp.ngay_ket_thuc, hp.gia_thue,
                       p.ten_phong, nt.ho_ten, nt.so_dien_thoai
                FROM hop_dong hp
                JOIN phong p     ON p.id  = hp.phong_id
                JOIN nguoi_thue nt ON nt.id = hp.nguoi_thue_id
                WHERE hp.trang_thai = 'hieu_luc'
                ORDER BY hp.ngay_ket_thuc ASC
                LIMIT 6";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function dashboard_tong_doanh_thu() {
        $sql = "SELECT COALESCE(SUM(tong_tien), 0) FROM hoa_don WHERE trang_thai = 'da_thanh_toan'";
        return (float)$this->db->query($sql)->fetchColumn();
    }

    public function dashboard_tong_cho_thu() {
        $sql = "SELECT COALESCE(SUM(tong_tien), 0) FROM hoa_don WHERE trang_thai IN ('chua_thanh_toan','cho_xac_nhan')";
        return (float)$this->db->query($sql)->fetchColumn();
    }
    public function dashboard_lay_su_co_canh_bao() {
        $sql = "SELECT s.*, p.ten_phong, nt.so_dien_thoai as sdt_khach,
       DATEDIFF(CURDATE(), s.ngay_bao_cao) as ngay_qua_han
FROM su_co s
JOIN phong p ON s.phong_id = p.id
JOIN hop_dong hd ON p.id = hd.phong_id
JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
WHERE s.trang_thai != 'da_xu_ly'
  AND (
      s.muc_do_uu_tien = 'khan_cap'                  
      OR DATEDIFF(CURDATE(), s.ngay_bao_cao) >= 3         
  )
ORDER BY s.muc_do_uu_tien DESC, ngay_qua_han DESC";
        
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}