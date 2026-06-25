<?php
require_once 'config/database.php';

class EquipmentModel
{
    private $db;
    private $table = "thiet_bi";


    public function __construct($db_connection)
    {
        $this->db = $db_connection;
    }

    public function getAll($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];


        if (!empty($filters['loai_thiet_bi'])) {
            $sql .= " AND loai_thiet_bi = ?";
            $params[] = $filters['loai_thiet_bi'];
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([(int)$id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result : null;
    }


    public function insert($data)
    {
        $sql = "INSERT INTO {$this->table} (ten_thiet_bi, loai_thiet_bi, hinh_anh, mo_ta) 
            VALUES (:ten, :loai, :hinh_anh, :mo_ta)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':ten', $data['ten_thiet_bi']);
        $stmt->bindValue(':loai', $data['loai_thiet_bi']);
        $stmt->bindValue(':hinh_anh', $data['hinh_anh'] ?? null);
        $stmt->bindValue(':mo_ta', $data['mo_ta']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET 
                ten_thiet_bi = :ten, 
                loai_thiet_bi = :loai, 
                hinh_anh = :hinh, 
                mo_ta = :mo_ta 
            WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':ten', $data['ten_thiet_bi']);
        $stmt->bindValue(':loai', $data['loai_thiet_bi']);
        $stmt->bindValue(':hinh', $data['hinh_anh'] ?? null);
        $stmt->bindValue(':mo_ta', $data['mo_ta']);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);

        return $stmt->execute();
    }


    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([(int)$id]);
    }
}
