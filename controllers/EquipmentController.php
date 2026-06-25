<?php

require_once 'Models/EquipmentModel.php';

class EquipmentController
{
    private $db;
    private $equipmentModel;

    private const IMAGE_DIR = 'public/assets/images/';

    public function __construct($db_connection)
    {
        $this->db = $db_connection;
        $this->equipmentModel = new EquipmentModel($this->db);
    }

    public function index()
    {
        $filters = [
            'loai_thiet_bi' => $_GET['loai_thiet_bi'] ?? ''
        ];
        $danh_sach_thiet_bi = $this->equipmentModel->getAll($filters);
        require_once 'views/admin/Equipment/index.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hinh_anh = 'default.jpg';
            if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
                $dir = self::IMAGE_DIR;


                if (!file_exists($dir)) {
                    mkdir($dir, 0777, true);
                }

                $ext = pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION);
                $hinh_anh = 'equip_' . time() . '_' . rand(1000, 9999) . '.' . $ext;

                move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $dir . $hinh_anh);
            }

            $data = [
                'ten_thiet_bi'  => trim($_POST['ten_thiet_bi']),
                'loai_thiet_bi' => trim($_POST['loai_thiet_bi']),
                'hinh_anh'      => $hinh_anh,
                'mo_ta'         => trim($_POST['mo_ta'] ?? '')
            ];

            if (!empty($data['ten_thiet_bi']) && !empty($data['loai_thiet_bi'])) {
                if ($this->equipmentModel->insert($data)) {
                    header("Location: admin.php?controller=equipment&msg=success");
                    exit();
                }
            }

            header("Location: admin.php?controller=equipment&msg=error");
            exit();
        }
    }

    public function edit()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if (!$id) {
            echo "<div class='text-danger'>Thiếu ID thiết bị!</div>";
            return;
        }

        $equipment = $this->equipmentModel->getById($id);

        if ($equipment) {
            require_once 'views/admin/Equipment/edit.php';
        } else {
            echo "<div class='text-danger'>Không tìm thấy dữ liệu thiết bị!</div>";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if (!$id) {
                header("Location: admin.php?controller=equipment&msg=error");
                exit();
            }

            $current_equip = $this->equipmentModel->getById($id);
            $hinh_anh = $current_equip['hinh_anh'] ?? 'default.jpg';

            if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
                $dir = self::IMAGE_DIR;

                $ext = pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION);
                $new_image = 'equip_' . time() . '_' . rand(1000, 9999) . '.' . $ext;

                if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $dir . $new_image)) {
                    if (!empty($hinh_anh) && $hinh_anh !== 'default.jpg' && file_exists($dir . $hinh_anh)) {
                        unlink($dir . $hinh_anh);
                    }
                    $hinh_anh = $new_image;
                }
            }

            $data = [
                'ten_thiet_bi'  => trim($_POST['ten_thiet_bi']),
                'loai_thiet_bi' => trim($_POST['loai_thiet_bi']),
                'hinh_anh'      => $hinh_anh,
                'mo_ta'         => trim($_POST['mo_ta'] ?? '')
            ];

            if (!empty($data['ten_thiet_bi']) && !empty($data['loai_thiet_bi'])) {
                if ($this->equipmentModel->update($id, $data)) {
                    header("Location: admin.php?controller=equipment&msg=updated");
                    exit();
                }
            }

            header("Location: admin.php?controller=equipment&msg=error");
            exit();
        }
    }

    public function delete($id)
    {
        if ($id) {
            $equip = $this->equipmentModel->getById($id);

            if ($this->equipmentModel->delete($id)) {
                $dir = self::IMAGE_DIR;

                if (!empty($equip['hinh_anh']) && $equip['hinh_anh'] !== 'default.jpg' && file_exists($dir . $equip['hinh_anh'])) {
                    unlink($dir . $equip['hinh_anh']);
                }
                header("Location: admin.php?controller=equipment&msg=deleted");
            }
        }
        header("Location: admin.php?controller=equipment&msg=error");
        exit();
    }
}
