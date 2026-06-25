<?php
class IncidentModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

public function getAll($filter = [])
{
    // Bổ sung logic tính is_qua_han ngay trong SQL
    $sql = "SELECT sc.*, p.ten_phong, nt.ho_ten, ps.mo_ta AS mo_ta_phi,
            (sc.thoi_han_xu_ly < NOW() AND sc.trang_thai != 'da_xu_ly') AS is_qua_han 
            FROM su_co sc
            JOIN phong p ON sc.phong_id = p.id
            JOIN nguoi_thue nt ON sc.nguoi_thue_id = nt.id
            LEFT JOIN phi_phat_sinh ps ON sc.id = ps.su_co_id
            WHERE 1=1";
            
    $params = [];

    // Lọc theo trạng thái
    if (!empty($filter['trang_thai'])) {
        $sql .= " AND sc.trang_thai = :trang_thai";
        $params['trang_thai'] = $filter['trang_thai'];
    }

    // MỚI: Lọc theo loại sự cố
    if (!empty($filter['loai_su_co'])) {
        $sql .= " AND sc.loai_su_co = :loai_su_co";
        $params['loai_su_co'] = $filter['loai_su_co'];
    }

    // MỚI: Lọc theo phòng
    if (!empty($filter['phong_id'])) {
        $sql .= " AND sc.phong_id = :phong_id";
        $params['phong_id'] = $filter['phong_id'];
    }
    
    // Sắp xếp: Phiếu quá hạn lên đầu -> Mới nhất sau đó
    $sql .= " ORDER BY is_qua_han DESC, sc.ngay_bao_cao DESC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

  public function update($id, $data)
{
    // Thêm trường ngay_hoan_thanh vào câu SQL
    $sql = "UPDATE su_co SET 
            trang_thai = :trang_thai, 
            muc_do_uu_tien = :muc_do, 
            chi_phi = :chi_phi, 
            ben_chiu_phi = :ben_chi_phi,
            ngay_bao_cao = CASE WHEN :trang_thai = 'da_xu_ly' THEN NOW() ELSE ngay_bao_cao END
            WHERE id = :id";
            
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        'id' => $id,
        'trang_thai' => $data['trang_thai'],
        'muc_do' => $data['muc_do'],
        'chi_phi' => $data['chi_phi'],
        'ben_chi_phi' => $data['ben_chi_phi']
    ]);
}

  public function getById($id)
{
    $sql = "SELECT sc.*, p.ten_phong, nt.ho_ten AS ten_nguoi_thue 
            FROM su_co sc
            JOIN phong p ON sc.phong_id = p.id
            JOIN nguoi_thue nt ON sc.nguoi_thue_id = nt.id
            WHERE sc.id = :id";
            
    $stmt = $this->conn->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function addPhiPhatSinh($data)
    {
        $sql = "INSERT INTO phi_phat_sinh (su_co_id, nguoi_thue_id, mo_ta, so_tien) 
            VALUES (:su_co_id, :nguoi_thue_id, :mo_ta, :so_tien)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function deletePhiPhatSinhBySuCo($id)
    {
        $sql = "DELETE FROM phi_phat_sinh WHERE su_co_id = :id AND trang_thai = 'chua_tinh'";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    public function getPhiPhatSinhBySuCo($id)
    {
        $sql = "SELECT mo_ta FROM phi_phat_sinh WHERE su_co_id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function beginTransaction()
    {
        return $this->conn->beginTransaction();
    }
    public function commit()
    {
        return $this->conn->commit();
    }
    public function rollBack()
    {
        return $this->conn->rollBack();
    }

public function getUrgentReports() {
    // 1. Dùng 'so_dien_thoai' thay vì 'sdt'
    // 2. Tính toán 'ngay_qua_han' bằng DATEDIFF dựa trên thời hạn xử lý
    $sql = "SELECT sc.*, p.ten_phong, nt.so_dien_thoai AS sdt_khach, 
            DATEDIFF(NOW(), sc.thoi_han_xu_ly) as ngay_qua_han 
            FROM su_co sc
            JOIN phong p ON sc.phong_id = p.id
            JOIN nguoi_thue nt ON sc.nguoi_thue_id = nt.id
            WHERE sc.trang_thai IN ('cho_xu_ly', 'dang_xu_ly') 
            AND (sc.muc_do_uu_tien = 'khan_cap' OR sc.thoi_han_xu_ly < NOW())";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getTongChiPhiSuaChua($thang, $nam) {
    $sql = "SELECT SUM(chi_phi) AS tong_chi_phi 
            FROM su_co 
            WHERE ben_chiu_phi = 'chu_tro' 
            AND trang_thai = 'da_xu_ly' 
            AND MONTH(ngay_bao_cao) = :thang 
            AND YEAR(ngay_bao_cao) = :nam";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([':thang' => $thang, ':nam' => $nam]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return (float)($result['tong_chi_phi'] ?? 0);
}
}
