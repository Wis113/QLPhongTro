<?php
class TenantModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function tenant_lay_phan_trang($trang, $tu_khoa = '', $gioi_tinh = '', $sap_xep = 'id_desc') {
        $dieu_kien = [];
        if ($tu_khoa !== '') {
            $dieu_kien[] = "(nt.ho_ten LIKE :search1 OR nt.so_dien_thoai LIKE :search2 OR nt.cccd LIKE :search3)";
        }
        if ($gioi_tinh !== '') {
            $dieu_kien[] = "nt.gioi_tinh = :gioi_tinh";
        }

        $where = $dieu_kien ? 'WHERE ' . implode(' AND ', $dieu_kien) : '';

        $order_by = "ORDER BY nt.id DESC";
        if ($sap_xep === 'id_asc')   $order_by = "ORDER BY nt.id ASC";
        if ($sap_xep === 'ten_asc')  $order_by = "ORDER BY nt.ho_ten ASC";
        if ($sap_xep === 'ten_desc') $order_by = "ORDER BY nt.ho_ten DESC";

        $sql_data = "SELECT nt.*, tk.email 
                     FROM nguoi_thue nt 
                     LEFT JOIN tai_khoan tk ON nt.tai_khoan_id = tk.id 
                     $where $order_by";
        
        $stmt_data = $this->db->prepare($sql_data);
        if ($tu_khoa !== '') {
            $like = "%$tu_khoa%";
            $stmt_data->bindValue(':search1', $like);
            $stmt_data->bindValue(':search2', $like);
            $stmt_data->bindValue(':search3', $like);
        }
        if ($gioi_tinh !== '') {
            $stmt_data->bindValue(':gioi_tinh', $gioi_tinh);
        }
        
        $stmt_data->execute();
        $danh_sach = $stmt_data->fetchAll(PDO::FETCH_ASSOC);
        $tong_ban_ghi = count($danh_sach);

        return [
            'danh_sach'     => $danh_sach,
            'tong_so_trang' => 1,
            'tong_ban_ghi'  => $tong_ban_ghi
        ];
    }

    public function tenant_tao_moi($du_lieu) {
        $sql = "INSERT INTO nguoi_thue (tai_khoan_id, ho_ten, so_dien_thoai, cccd, ngay_sinh, gioi_tinh, dia_chi, ngay_vao) 
                VALUES (:tai_khoan_id, :ho_ten, :so_dien_thoai, :cccd, :ngay_sinh, :gioi_tinh, :dia_chi, :ngay_vao)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':tai_khoan_id' => $du_lieu['tai_khoan_id'] ?: null,
            ':ho_ten'       => $du_lieu['ho_ten'],
            ':so_dien_thoai'=> $du_lieu['so_dien_thoai'] ?: null,
            ':cccd'         => $du_lieu['cccd'] ?: null,
            ':ngay_sinh'    => $du_lieu['ngay_sinh'] ?: null,
            ':gioi_tinh'    => $du_lieu['gioi_tinh'] ?: null,
            ':dia_chi'      => $du_lieu['dia_chi'] ?: null,
            ':ngay_vao'     => $du_lieu['ngay_vao'] ?: null
        ]);
    }

    public function tenant_cap_nhat($id, $du_lieu) {
        $sql = "UPDATE nguoi_thue 
                SET ho_ten = :ho_ten, so_dien_thoai = :so_dien_thoai, cccd = :cccd, 
                    ngay_sinh = :ngay_sinh, gioi_tinh = :gioi_tinh, dia_chi = :dia_chi, 
                    ngay_vao = :ngay_vao, tai_khoan_id = :tai_khoan_id
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':ho_ten'       => $du_lieu['ho_ten'],
            ':so_dien_thoai'=> $du_lieu['so_dien_thoai'] ?: null,
            ':cccd'         => $du_lieu['cccd'] ?: null,
            ':ngay_sinh'    => $du_lieu['ngay_sinh'] ?: null,
            ':gioi_tinh'    => $du_lieu['gioi_tinh'] ?: null,
            ':dia_chi'      => $du_lieu['dia_chi'] ?: null,
            ':ngay_vao'     => $du_lieu['ngay_vao'] ?: null,
            ':tai_khoan_id' => $du_lieu['tai_khoan_id'] ?: null,
            ':id'           => $id
        ]);
    }

    public function tenant_xoa($id) {
        $sql = "DELETE FROM nguoi_thue WHERE id = ?";
        return $this->db->prepare($sql)->execute([$id]);
    }

    public function tenant_lay_theo_id($id) {
        $sql = "SELECT nt.*, tk.email, tk.ten_tk, 
                       p.ten_phong AS phong_dang_thue, 
                       hd.gia_thue AS gia_thue_hd, 
                       hd.ngay_bat_dau, hd.ngay_ket_thuc
                FROM nguoi_thue nt 
                LEFT JOIN tai_khoan tk ON nt.tai_khoan_id = tk.id 
                LEFT JOIN hop_dong hd ON nt.id = hd.nguoi_thue_id AND hd.trang_thai = 'Con_hieu_luc'
                LEFT JOIN phong p ON hd.phong_id = p.id
                WHERE nt.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function tenant_thong_ke() {
        $sql = "SELECT 
                    COUNT(*) AS tong,
                    SUM(CASE WHEN gioi_tinh = 'Nam' THEN 1 ELSE 0 END) AS nam,
                    SUM(CASE WHEN gioi_tinh = 'Nu' THEN 1 ELSE 0 END) AS nu,
                    COUNT(DISTINCT CASE WHEN id IN (SELECT DISTINCT nguoi_thue_id FROM hop_dong WHERE trang_thai = 'Con_hieu_luc') THEN id END) AS dang_thue_phong
                FROM nguoi_thue";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC) ?: ['tong' => 0, 'nam' => 0, 'nu' => 0, 'dang_thue_phong' => 0];
    }

    public function tenant_lay_tai_khoan_chua_co_ho_so() {
        $sql = "SELECT id, ten_tk, email FROM tai_khoan 
                WHERE vai_tro = 'nguoi_thue' 
                AND id NOT IN (SELECT tai_khoan_id FROM nguoi_thue WHERE tai_khoan_id IS NOT NULL)";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}