<?php
class ContractModel
{
    private $db;

    public function __construct($dbConnection)
    {
        $this->db = $dbConnection;
    }

    public function contract_lay_phan_trang($trang, $tu_khoa = '', $trang_thai = '', $sap_xep = 'id_desc')
    {
        $dieu_kien = [];
        $tham_so   = [];

        if ($tu_khoa !== '') {
            $dieu_kien[] = "(p.ten_phong LIKE ? OR nt.ho_ten LIKE ? OR hd.id LIKE ?)";
            $like = "%$tu_khoa%";
            array_push($tham_so, $like, $like, $like);
        }

        if ($trang_thai !== '') {
            $dieu_kien[] = "hd.trang_thai = ?";
            $tham_so[]   = $trang_thai;
        }

        $where = $dieu_kien ? 'WHERE ' . implode(' AND ', $dieu_kien) : '';

        $orderBy = "hd.id DESC";
        if ($sap_xep === 'id_asc')   $orderBy = "hd.id ASC";
        if ($sap_xep === 'gia_desc')  $orderBy = "hd.gia_thue DESC";
        if ($sap_xep === 'gia_asc')   $orderBy = "hd.gia_thue ASC";

        $sql = "SELECT hd.*, p.ten_phong, nt.ho_ten, nt.so_dien_thoai 
                FROM hop_dong hd
                JOIN phong p ON hd.phong_id = p.id
                JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
                $where
                ORDER BY $orderBy";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($tham_so);
        $danh_sach = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'danh_sach'   => $danh_sach,
            'tong_trang'  => 1,
            'trang_hien_tai' => 1
        ];
    }


    public function contract_lay_phong_trong()
    {
        $sql = "SELECT id, ten_phong, gia_thue, so_nguoi_toi_da FROM phong WHERE trang_thai = 'trong' ORDER BY ten_phong ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contract_lay_tat_ca_phong_ho_tro_sua($hop_dong_id)
    {
        $sql = "SELECT id, ten_phong, trang_thai 
                FROM phong 
                WHERE trang_thai = 'trong' 
                   OR id = (SELECT phong_id FROM hop_dong WHERE id = :hop_dong_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':hop_dong_id', (int)$hop_dong_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contract_lay_tai_khoan_nguoi_thue()
    {
        $sql = "SELECT id, ho_ten, so_dien_thoai FROM nguoi_thue ORDER BY ho_ten ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contract_thong_ke()
    {
        $sql = "SELECT 
                    COUNT(*) as tong,
                    SUM(CASE WHEN trang_thai = 'hieu_luc' THEN 1 ELSE 0 END) as hieu_luc,
                    SUM(CASE WHEN trang_thai = 'het_han' THEN 1 ELSE 0 END) as het_han,
                    SUM(CASE WHEN trang_thai = 'da_huy' THEN 1 ELSE 0 END) as da_huy
                FROM hop_dong";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public function contract_lay_theo_id($id)
    {
        $sql = "SELECT hd.*, 
                       p.ten_phong, 
                       p.so_nguoi_toi_da,
                       nt.ho_ten, 
                       nt.so_dien_thoai,
                       nt.cccd,
                       nt.dia_chi
                FROM hop_dong hd
                JOIN phong p ON hd.phong_id = p.id
                JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
                WHERE hd.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $hd = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($hd) {
            $sql_tv = "SELECT hdtv.nguoi_thue_id, nt.ho_ten, nt.cccd, nt.so_dien_thoai, nt.dia_chi
                       FROM hop_dong_thanh_vien hdtv
                       JOIN nguoi_thue nt ON hdtv.nguoi_thue_id = nt.id
                       JOIN hop_dong hd ON hdtv.hop_dong_id = hd.id
                       WHERE hdtv.hop_dong_id = :id
                         AND hdtv.nguoi_thue_id != hd.nguoi_thue_id";
            $stmt_tv = $this->db->prepare($sql_tv);
            $stmt_tv->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt_tv->execute();
            $hd['thanh_vien'] = $stmt_tv->fetchAll(PDO::FETCH_ASSOC);
        }

        return $hd;
    }

    public function contract_cap_nhat($id, $data, $thanh_vien_ghep = [])
    {
        try {
            $this->db->beginTransaction();

            $sql = "UPDATE hop_dong SET 
                        phong_id   = :phong_id, 
                        gia_thue   = :gia_thue, 
                        tien_coc   = :tien_coc, 
                        dieu_khoan = :dieu_khoan 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $data['id'] = $id;
            $stmt->execute($data);

            $this->db->prepare("DELETE FROM hop_dong_thanh_vien WHERE hop_dong_id = ?")->execute([$id]);

            if (!empty($thanh_vien_ghep)) {
                $sql_tv = "INSERT INTO hop_dong_thanh_vien (hop_dong_id, nguoi_thue_id) VALUES (:hd_id, :nt_id)";
                $stmt_tv = $this->db->prepare($sql_tv);
                foreach ($thanh_vien_ghep as $tv_id) {
                    $tv_id = (int)$tv_id;
                    if ($tv_id > 0) {
                        $stmt_tv->execute([':hd_id' => $id, ':nt_id' => $tv_id]);
                    }
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function contract_them_moi($data, $thanh_vien_ids = [], $dich_vu_ids = [])
    {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO hop_dong 
                        (phong_id, nguoi_thue_id, ngay_bat_dau, ngay_ket_thuc, gia_thue, tien_coc, chi_so_dien_dau_ky, chi_so_nuoc_dau_ky, dieu_khoan, trang_thai)
                    VALUES 
                        (:phong_id, :nguoi_thue_id, :ngay_bat_dau, :ngay_ket_thuc, :gia_thue, :tien_coc, :chi_so_dien_dau_ky, :chi_so_nuoc_dau_ky, :dieu_khoan, :trang_thai)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':phong_id'           => $data['phong_id'],
                ':nguoi_thue_id'      => $data['nguoi_thue_id'],
                ':ngay_bat_dau'       => $data['ngay_bat_dau'],
                ':ngay_ket_thuc'      => $data['ngay_ket_thuc'],
                ':gia_thue'           => $data['gia_thue'],
                ':tien_coc'           => $data['tien_coc'],
                ':chi_so_dien_dau_ky' => $data['chi_so_dien_dau_ky'],
                ':chi_so_nuoc_dau_ky' => $data['chi_so_nuoc_dau_ky'],
                ':dieu_khoan'         => $data['dieu_khoan'],
                ':trang_thai'         => $data['trang_thai'],
            ]);

            $hop_dong_id = $this->db->lastInsertId();
            $stmt_update_phong = $this->db->prepare("UPDATE phong SET trang_thai = 'da_thue' WHERE id = ?");
            $stmt_update_phong->execute([$data['phong_id']]);
            if (!empty($thanh_vien_ids) && is_array($thanh_vien_ids)) {
                $sql_tv = "INSERT INTO hop_dong_thanh_vien (hop_dong_id, nguoi_thue_id) VALUES (:hd_id, :nt_id)";
                $stmt_tv = $this->db->prepare($sql_tv);
                foreach ($thanh_vien_ids as $tv_id) {
                    $tv_id = (int)$tv_id;
                    if ($tv_id > 0) {
                        $stmt_tv->execute([':hd_id' => $hop_dong_id, ':nt_id' => $tv_id]);
                    }
                }
            }

            if (!empty($dich_vu_ids) && is_array($dich_vu_ids)) {
                $sql_dv = "INSERT INTO hop_dong_dich_vu (hop_dong_id, dich_vu_id) VALUES (:hd_id, :dv_id)";
                $stmt_dv = $this->db->prepare($sql_dv);
                foreach ($dich_vu_ids as $dv_id) {
                    $dv_id = (int)$dv_id;
                    if ($dv_id > 0) {
                        $stmt_dv->execute([':hd_id' => $hop_dong_id, ':dv_id' => $dv_id]);
                    }
                }
            }

            $this->db->commit();
            return $hop_dong_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            // THAY ĐỔI DÒNG NÀY:
            die("Lỗi Database chi tiết: " . $e->getMessage());
        }
    }


    public function contract_ket_thuc($id)
    {
        $id = (int)$id;

        $stmt = $this->db->prepare("SELECT phong_id FROM hop_dong WHERE id = ?");
        $stmt->execute([$id]);
        $hd = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$hd) return false;

        $stmt2 = $this->db->prepare("UPDATE hop_dong SET trang_thai = 'het_han' WHERE id = ?");
        $stmt2->execute([$id]);

        $stmt3 = $this->db->prepare("UPDATE phong SET trang_thai = 'trong' WHERE id = ?");
        $stmt3->execute([$hd['phong_id']]);

        return true;
    }
}
