<?php
require_once 'config/database.php';

class RoomModel
{
    private $db;
    public function __construct($dbConnection)
    {
        $this->db = $dbConnection;
    }

    public function getAllRooms($filters = [])
    {
        $sql = "SELECT p.*, nt.ho_ten as ten_nguoi_thue 
            FROM phong p 
            LEFT JOIN hop_dong hd ON p.id = hd.phong_id  
            LEFT JOIN nguoi_thue nt ON hd.nguoi_thue_id = nt.id
            WHERE p.trang_thai_xoa = 0";
        $params = [];


        if (!empty($filters['tang'])) {
            $sql .= " AND tang = :tang";
            $params[':tang'] = "Tầng " . $filters['tang'];
        }


        if (!empty($filters['trang_thai'])) {
            if ($filters['trang_thai'] == 'Trống') $sql .= " AND p.trang_thai = 'trong'";
            elseif ($filters['trang_thai'] == 'Đang thuê') $sql .= " AND p.trang_thai = 'da_thue'";
            elseif ($filters['trang_thai'] == 'Bảo trì') $sql .= " AND p.trang_thai = 'bao_tri'";
        }

        if (!empty($filters['gia'])) {
            if ($filters['gia'] == 'duoi-2tr') $sql .= " AND p.gia_thue < 2000000";
            elseif ($filters['gia'] == '2tr-3tr') $sql .= " AND p.gia_thue BETWEEN 2000000 AND 3000000";
            elseif ($filters['gia'] == 'tren-3tr') $sql .= " AND p.gia_thue > 3000000";
        }

        $sql .= " ORDER BY ten_phong ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

  public function insertRoom($ten_phong, $tang, $gia_thue, $dien_tich, $so_nguoi_toi_da, $trang_thai, $mo_ta, $anh_phong)
{
    $sql = "INSERT INTO phong (ten_phong, tang, gia_thue, dien_tich, so_nguoi_toi_da, trang_thai, mo_ta, anh_phong) 
            VALUES (:ten_phong, :tang, :gia_thue, :dien_tich, :so_nguoi_toi_da, :trang_thai, :mo_ta, :anh_phong)";

    try {
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':ten_phong'       => $ten_phong,
            ':tang'            => $tang,
            ':gia_thue'        => $gia_thue,
            ':dien_tich'       => $dien_tich,
            ':so_nguoi_toi_da' => $so_nguoi_toi_da,
            ':trang_thai'      => $trang_thai,
            ':mo_ta'           => $mo_ta,
            ':anh_phong'       => $anh_phong
        ]);
        
        return $this->db->lastInsertId();
    } catch (PDOException $e) {
        die("Lỗi Database: " . $e->getMessage());
    }
}
    public function checkDuplicateRoomName($ten_phong)
    {
        $sql = "SELECT COUNT(*) FROM phong WHERE ten_phong = :ten_phong";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':ten_phong', $ten_phong);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }


    public function checkDuplicateRoomNameEdit($ten_phong, $id)
    {
        $sql = "SELECT COUNT(*) FROM phong WHERE ten_phong = :ten_phong AND id != :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':ten_phong', $ten_phong);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }


    public function getRoomById($id)
    {
        $sql = "SELECT * FROM phong WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateRoom($id, $ten_phong, $tang, $gia_thue, $dien_tich, $so_nguoi_toi_da, $trang_thai, $mo_ta, $anh_phong)
    {
        $sql = "UPDATE phong SET 
                ten_phong = :ten_phong, tang = :tang, gia_thue = :gia_thue, 
                dien_tich = :dien_tich, so_nguoi_toi_da = :so_nguoi_toi_da, 
                trang_thai = :trang_thai, mo_ta = :mo_ta, anh_phong = :anh_phong 
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':ten_phong', $ten_phong);
        $stmt->bindParam(':tang', $tang);
        $stmt->bindParam(':gia_thue', $gia_thue, PDO::PARAM_INT);
        $stmt->bindParam(':dien_tich', $dien_tich);
        $stmt->bindParam(':so_nguoi_toi_da', $so_nguoi_toi_da, PDO::PARAM_INT);
        $stmt->bindParam(':trang_thai', $trang_thai);
        $stmt->bindParam(':mo_ta', $mo_ta);
        $stmt->bindParam(':anh_phong', $anh_phong);

        return $stmt->execute();
    }

    public function deleteRoom($id)
    {
        try {
            $sql_check = "SELECT COUNT(*) FROM hop_dong 
                      WHERE phong_id = :id AND trang_thai = 'hieu_luc'";

            $stmt_check = $this->db->prepare($sql_check);
            $stmt_check->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt_check->execute();

            if ($stmt_check->fetchColumn() > 0) {
                return "cannot_delete_rented";
            }

            $sql_soft_delete = "UPDATE phong SET trang_thai_xoa = 1 WHERE id = :id";
            $stmt = $this->db->prepare($sql_soft_delete);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function insertRoomEquipment($phong_id, $mang_thiet_bi)
    {
        $sql_delete = "DELETE FROM phong_thiet_bi WHERE phong_id = :phong_id";
        $stmt_del = $this->db->prepare($sql_delete);
        $stmt_del->bindParam(':phong_id', $phong_id, PDO::PARAM_INT);
        $stmt_del->execute();

        if (empty($mang_thiet_bi) || !is_array($mang_thiet_bi)) return true;

        $sql_insert = "INSERT INTO phong_thiet_bi (phong_id, thiet_bi_id, so_luong, tinh_trang) 
                   VALUES (:phong_id, :thiet_bi_id, :so_luong, :tinh_trang)";
        $stmt_ins = $this->db->prepare($sql_insert);

        foreach ($mang_thiet_bi as $key => $info) {
            $thiet_bi_id = 0;
            $so_luong = 1;
            $tinh_trang = 'Tốt';

            if (is_array($info)) {
                $is_selected = (isset($info['selected']) && $info['selected'] == 1) || (isset($info['chon']) && $info['chon'] == 1);

                if ($is_selected) {
                    $thiet_bi_id = intval($key);
                    $so_luong = isset($info['so_luong']) ? intval($info['so_luong']) : 1;
                    $tinh_trang = $info['tinh_trang'] ?? 'Tốt';
                } else {
                    continue;
                }
            } else {
                $thiet_bi_id = intval($info);
                $so_luong = 1;
                $tinh_trang = 'Tốt';
            }

            if ($thiet_bi_id > 0) {
                $stmt_ins->bindValue(':phong_id', $phong_id, PDO::PARAM_INT);
                $stmt_ins->bindValue(':thiet_bi_id', $thiet_bi_id, PDO::PARAM_INT);
                $stmt_ins->bindValue(':so_luong', $so_luong, PDO::PARAM_INT);
                $stmt_ins->bindValue(':tinh_trang', $tinh_trang);
                $stmt_ins->execute();
            }
        }
        return true;
    }

    public function getEquipmentByRoomId($phong_id)
    {
        $sql = "SELECT ptb.*, tb.ten_thiet_bi 
                FROM phong_thiet_bi ptb
                JOIN thiet_bi tb ON ptb.thiet_bi_id = tb.id
                WHERE ptb.phong_id = :phong_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':phong_id', $phong_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAllEquipment()
    {
        $sql = "SELECT * FROM thiet_bi ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getContractById($id)
    {
        $sql = "SELECT hd.*, p.ten_phong 
            FROM hop_dong hd 
            JOIN phong p ON hd.phong_id = p.id 
            WHERE hd.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getActiveContracts()
    {
        $sql = "SELECT hd.*, p.ten_phong, p.gia_thue 
            FROM hop_dong hd 
            JOIN phong p ON hd.phong_id = p.id 
            WHERE hd.trang_thai = 'hieu_luc'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function restoreRoom($id)
    {
        try {

            $stmt = $this->db->prepare("SELECT ten_phong FROM phong WHERE id = ?");
            $stmt->execute([$id]);
            $phong = $stmt->fetch();

            $sql_check = "SELECT COUNT(*) FROM phong WHERE ten_phong = ? AND trang_thai_xoa = 0";
            $stmt_check = $this->db->prepare($sql_check);
            $stmt_check->execute([$phong['ten_phong']]);

            if ($stmt_check->fetchColumn() > 0) {
                return "duplicate_name";
            }

            $stmt_restore = $this->db->prepare("UPDATE phong SET trang_thai_xoa = 0 WHERE id = ?");
            return $stmt_restore->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function getDeletedRooms()
    {
        $sql = "SELECT * FROM phong WHERE trang_thai_xoa = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
