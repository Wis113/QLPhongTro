<?php
class UserModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function user_email_ton_tai($email, $loai_tru_id = 0) {
        $sql = "SELECT id FROM tai_khoan WHERE email = :email AND id != :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $loai_tru_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ? true : false;
    }

    public function user_so_dien_thoai_ton_tai($sdt, $loai_tru_id = 0) {
        if (empty($sdt)) return false;
        $sql = "SELECT id FROM tai_khoan WHERE so_dien_thoai = :sdt AND id != :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':sdt', $sdt);
        $stmt->bindParam(':id', $loai_tru_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ? true : false;
    }

    public function user_tao_moi($du_lieu) {
        try {
            $sql = "INSERT INTO tai_khoan (ten_tk, so_dien_thoai, email, mat_khau, vai_tro) 
                    VALUES (:ten_tk, :so_dien_thoai, :email, :mat_khau, :vai_tro)";
            
            $stmt = $this->db->prepare($sql);
            $mat_khau_hash = password_hash($du_lieu['mat_khau'], PASSWORD_DEFAULT);
            
            $stmt->bindParam(':ten_tk', $du_lieu['ten_tk']);
            $stmt->bindParam(':so_dien_thoai', $du_lieu['so_dien_thoai']);
            $stmt->bindParam(':email', $du_lieu['email']);
            $stmt->bindParam(':mat_khau', $mat_khau_hash);
            $stmt->bindParam(':vai_tro', $du_lieu['vai_tro']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Lỗi tạo mới tài khoản: " . $e->getMessage());
            return false;
        }
    }

    // Đối chieyes với đăng nhập
    public function user_lay_theo_email($email) {
        $sql = "SELECT * FROM tai_khoan WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function layThongTinNguoiThue($user_id) {
        try {
            $sql = "SELECT nt.id, h.phong_id 
                    FROM nguoi_thue nt
                    LEFT JOIN hop_dong h ON nt.id = h.nguoi_thue_id
                    WHERE nt.tai_khoan_id = :uid LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['uid' => $user_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
    
    public function user_lay_phan_trang($trang, $tu_khoa = '', $vai_tro = '', $sap_xep = 'id_desc') {
        $sql_where = " WHERE 1=1";
        $params = [];

        if ($tu_khoa !== '') {
            $sql_where .= " AND (ten_tk LIKE :tk1 OR email LIKE :tk2 OR so_dien_thoai LIKE :tk3)";
            $like_val = "%$tu_khoa%";
            $params[':tk1'] = $like_val;
            $params[':tk2'] = $like_val;
            $params[':tk3'] = $like_val;
        }

        if ($vai_tro !== '') {
            $sql_where .= " AND vai_tro = :vai_tro";
            $params[':vai_tro'] = $vai_tro;
        }

        $order_by = "id DESC";
        if ($sap_xep === 'ten_az')   $order_by = "ten_tk ASC";
        if ($sap_xep === 'ten_za')   $order_by = "ten_tk DESC";
        if ($sap_xep === 'ngay_cu')  $order_by = "id ASC";

        $sql_data = "SELECT * FROM tai_khoan" . $sql_where . " ORDER BY " . $order_by;
        $stmt_data = $this->db->prepare($sql_data);
        
        foreach ($params as $key => $val) {
            $stmt_data->bindValue($key, $val);
        }
        $stmt_data->execute();
        
        return [
            'danh_sach'     => $stmt_data->fetchAll(PDO::FETCH_ASSOC),
            'tong_so_trang' => 1 
        ];
    }

    public function user_cap_nhat($id, $du_lieu) {
        try {
            $sdt = !empty($du_lieu['so_dien_thoai']) ? $du_lieu['so_dien_thoai'] : null;

            if (!empty($du_lieu['mat_khau'])) {
                $sql = "UPDATE tai_khoan SET ten_tk = :ten_tk, so_dien_thoai = :sdt, email = :email, mat_khau = :mat_khau, vai_tro = :vai_tro WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                $hash = password_hash($du_lieu['mat_khau'], PASSWORD_DEFAULT);
                $stmt->bindParam(':mat_khau', $hash);
            } else {
                $sql = "UPDATE tai_khoan SET ten_tk = :ten_tk, so_dien_thoai = :sdt, email = :email, vai_tro = :vai_tro WHERE id = :id";
                $stmt = $this->db->prepare($sql);
            }

            $stmt->bindParam(':ten_tk', $du_lieu['ten_tk']);
            $stmt->bindParam(':sdt', $sdt);
            $stmt->bindParam(':email', $du_lieu['email']);
            $stmt->bindParam(':vai_tro', $du_lieu['vai_tro']);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Lỗi cập nhật tài khoản: " . $e->getMessage());
            return false;
        }
    }

    public function user_xoa($id) {
        $sql = "DELETE FROM tai_khoan WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function user_da_co_ho_so_thue($userId) {
    $sql = "SELECT COUNT(*) as total FROM nguoi_thue WHERE tai_khoan_id = :tai_khoan_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['tai_khoan_id' => $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $result['total'] > 0;
    }
}