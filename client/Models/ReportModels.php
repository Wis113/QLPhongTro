<?php

class ReportModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function createReport($data)
    {
        $sql = "INSERT INTO su_co (
                phong_id, nguoi_thue_id, tieu_de, loai_su_co, 
                mo_ta, hinh_anh, muc_do_uu_tien, thoi_han_xu_ly, trang_thai
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'cho_xu_ly')";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['phong_id'],
            $data['nguoi_thue_id'],
            $data['tieu_de'],
            $data['loai_su_co'],
            $data['mo_ta'],
            $data['hinh_anh'],
            $data['muc_do'],
            $data['thoi_han']
        ]);
    }

public function getMyReports($userId, $filters = [])
{
    $sql = "SELECT * FROM su_co WHERE nguoi_thue_id = ?";
    $params = [$userId];

    if (!empty($filters['trang_thai'])) {
        $sql .= " AND trang_thai = ?";
        $params[] = $filters['trang_thai'];
    }

    if (!empty($filters['loai_su_co'])) {
        $sql .= " AND loai_su_co = ?";
        $params[] = $filters['loai_su_co'];
    }

    $sql .= " ORDER BY ngay_bao_cao DESC";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
