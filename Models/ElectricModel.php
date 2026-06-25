<?php
class ElectricModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getListByMonth($thang, $nam, $phong = null)
    {
        $sql = "SELECT p.id as phong_id, p.ten_phong, hd.id as hop_dong_id, hd.chi_so_dien_dau_ky, 
       h.id as hoa_don_id, h.thang, h.nam, 
       h.chi_so_dien_moi,COALESCE(
(SELECT chi_so_dien_moi FROM hoa_don 
 WHERE hop_dong_id = hd.id 
 AND nam = (CASE WHEN :thang = 1 THEN :nam - 1 ELSE :nam END)
 AND thang = (CASE WHEN :thang = 1 THEN 12 ELSE :thang - 1 END)
 LIMIT 1), 
    hd.chi_so_dien_dau_ky, 
    NULL 
) as chi_so_dien_cu_hien_thi
FROM phong p
INNER JOIN hop_dong hd ON p.id = hd.phong_id 
LEFT JOIN hoa_don h ON hd.id = h.hop_dong_id AND h.thang = :thang AND h.nam = :nam
WHERE hd.trang_thai = 'hieu_luc'";
        $params = [':thang' => $thang, ':nam' => $nam];
        if (!empty($phong)) {
            $sql .= " AND p.ten_phong LIKE :phong";
            $params[':phong'] = '%' . $phong . '%';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isMonthClosed($hop_dong_id, $thang, $nam)
    {
        $sql = "SELECT id FROM hoa_don 
            WHERE hop_dong_id = :hd_id 
            AND thang = :thang 
            AND nam = :nam 
            AND trang_thai != 'nhap_lieu'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':hd_id' => $hop_dong_id, ':thang' => $thang, ':nam' => $nam]);
        return (bool)$stmt->fetch();
    }
    public function hasAnyHistory($hop_dong_id)
    {
        $sql = "SELECT id FROM hoa_don WHERE hop_dong_id = :hd_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':hd_id' => $hop_dong_id]);
        return (bool)$stmt->fetch();
    }
    public function hasData($hop_dong_id, $thang, $nam)
    {
        $sql = "SELECT id FROM hoa_don WHERE hop_dong_id = :hd_id AND thang = :thang AND nam = :nam";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':hd_id' => $hop_dong_id, ':thang' => $thang, ':nam' => $nam]);
        return (bool)$stmt->fetch();
    }

    public function updateElectric($id, $hop_dong_id, $thang, $nam, $chi_so_cu, $chi_so_moi)
    {
        $sql_check = "SELECT id FROM hoa_don WHERE hop_dong_id = :hd_id AND thang = :thang AND nam = :nam";
        $stmt_check = $this->db->prepare($sql_check);
        $stmt_check->execute([':hd_id' => $hop_dong_id, ':thang' => $thang, ':nam' => $nam]);
        $existing = $stmt_check->fetch(PDO::FETCH_ASSOC);

        $chi_so_cu = !empty($chi_so_cu) ? $chi_so_cu : 0;

        if ($existing) {
            $sql = "UPDATE hoa_don SET chi_so_dien_moi = :moi, chi_so_dien_cu = :cu WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':moi' => $chi_so_moi, ':cu' => $chi_so_cu, ':id' => $existing['id']]);
        } else {
            $sql = "INSERT INTO hoa_don (hop_dong_id, thang, nam, chi_so_dien_cu, chi_so_dien_moi, trang_thai) 
                VALUES (:hd_id, :thang, :nam, :cu, :moi, 'nhap_lieu')";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':hd_id' => $hop_dong_id, ':thang' => $thang, ':nam' => $nam, ':cu' => $chi_so_cu, ':moi' => $chi_so_moi]);
        }
    }

    private function insertNew($hop_dong_id, $thang, $nam, $chi_so_cu, $chi_so_moi)
    {
        $sql = "INSERT INTO hoa_don (hop_dong_id, thang, nam, chi_so_dien_cu, chi_so_dien_moi, trang_thai) 
            VALUES (:hd_id, :thang, :nam, :cu, :moi, 'nhap_lieu')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':hd_id' => $hop_dong_id,
            ':thang' => $thang,
            ':nam' => $nam,
            ':cu' => $chi_so_cu,
            ':moi' => $chi_so_moi
        ]);
    }
}
