<?php
require_once './Models/RoomModel.php';
class RoomController {
    private $roomModel;
    public function __construct($db) {
        $this->roomModel = new RoomModel($db);
    }
  public function index() {
    $filters = [
        'tang'       => $_GET['tang'] ?? '',
        'trang_thai' => $_GET['trang_thai'] ?? '',
        'gia'        => $_GET['gia'] ?? ''
    ];

    $danh_sach_phong = $this->roomModel->getAllRooms($filters);
    $danh_sach_tb    = $this->roomModel->getAllEquipment();

    require_once __DIR__ . '/../views/admin/Room/index.php';
}
public function detail() {
    $id = (int)($_GET['id'] ?? 0);
    $room = $this->roomModel->getRoomById($id);
   
    $thiet_bi_phong = $this->roomModel->getEquipmentByRoomId($id);
    require_once __DIR__ . '/../views/admin/Room/detail.php';
    exit();
}
  public function store() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") return;
    $data = [
        'ten'   => trim($_POST['ten_phong'] ?? ''),
        'tang'  => $_POST['tang'] ?? '',
        'gia'   => (int)str_replace(',', '', $_POST['gia_thue'] ?? 0),
        'dien_tich' => (float)($_POST['dien_tich'] ?? 0),
        'nguoi' => (int)($_POST['so_nguoi_toi_da'] ?? 0),
        'tt'    => $_POST['trang_thai'] ?? '',
        'mo_ta' => $_POST['mo_ta'] ?? ''
    ];

if ($data['gia'] <= 0) {
    $error = 'Giá thuê không hợp lệ! Vui lòng nhập số tiền lớn hơn 0.';
} elseif ($data['dien_tich'] <= 0) {
    $error = 'Diện tích phòng không hợp lệ! Vui lòng nhập diện tích lớn hơn 0.';
} elseif ($data['nguoi'] <= 0) {
    $error = 'Số người tối đa không hợp lệ! Vui lòng nhập số người lớn hơn 0.';
} elseif ($this->roomModel->checkDuplicateRoomName($data['ten'])) {
    $error = "Tên phòng \"{$data['ten']}\" đã tồn tại trên hệ thống!";
}

if (isset($error)) {
    echo "<script>alert('{$error}'); window.history.back();</script>";
    exit();
}
    $anh = $this->handleImageUpload();
    $chuoi_anh = !empty($anh) ? implode(',', $anh) : 'default.jpg';

    $phong_id = $this->roomModel->insertRoom($data['ten'], $data['tang'], $data['gia'], $data['dien_tich'], $data['nguoi'], $data['tt'], $data['mo_ta'], $chuoi_anh);

    if ($phong_id) {
        $this->roomModel->insertRoomEquipment($phong_id, $_POST['thiet_bi'] ?? []);
        header("Location: admin.php?controller=room&action=index&msg=success");
        exit();
    }

    die("Lỗi: Không thể lưu dữ liệu.");
}

   public function edit() {
    $id = (int)($_GET['id'] ?? 0);
    $room = $id > 0 ? $this->roomModel->getRoomById($id) : null;
    $tat_ca_thiet_bi = $this->roomModel->getAllEquipment();
    $thiet_bi_da_co = $this->roomModel->getEquipmentByRoomId($id);

    $mapped_thiet_bi = [];
    foreach ($thiet_bi_da_co as $item) {
        $mapped_thiet_bi[$item['thiet_bi_id']] = [
            'so_luong' => $item['so_luong'],
            'tinh_trang' => $item['tinh_trang']
        ];
    }
    require_once __DIR__ . '/../views/admin/Room/edit.php';
    exit();
}

    public function update() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") return;

        $id = intval($_POST['id'] ?? 0);
        $ten_phong = trim($_POST['ten_phong'] ?? '');
        $tang = $_POST['tang'] ?? '';
        $gia_thue = intval(str_replace(',', '', $_POST['gia_thue'] ?? '0'));
        $dien_tich = floatval($_POST['dien_tich'] ?? 0);
        $so_nguoi_toi_da = intval($_POST['so_nguoi_toi_da'] ?? 0);
        $trang_thai = $_POST['trang_thai'] ?? '';
        $mo_ta = $_POST['mo_ta'] ?? '';
        if ($id <= 0) {
            echo "<script>alert('Lỗi: Hệ thống không nhận được ID phòng từ Form sửa!'); window.history.back();</script>";
            exit();
        }
        $error = empty($ten_phong) ? 'Tên phòng không được để trống!' : '';
        if ($gia_thue <= 0 || $dien_tich <= 0 || $so_nguoi_toi_da <= 0) {
            $error = 'Giá thuê, diện tích, số người phải lớn hơn 0!';
        } elseif ($this->roomModel->checkDuplicateRoomNameEdit($ten_phong, $id)) {
            $error = "Tên phòng \"{$ten_phong}\" đã tồn tại ở một phòng khác!";
        }
        if ($error) {
            echo "<script>alert('Lỗi: {$error}'); window.history.back();</script>";
            exit();
        }
        $oldRoom = $this->roomModel->getRoomById($id);
        $mang_anh_con_lai = !empty($oldRoom['anh_phong']) ? explode(',', $oldRoom['anh_phong']) : [];
        $mang_anh_con_lai = array_filter(array_map('trim', $mang_anh_con_lai));
        if (isset($_POST['anh_xoa']) && is_array($_POST['anh_xoa'])) {
            $mang_anh_xoa = $_POST['anh_xoa'];
            $mang_anh_con_lai = array_filter($mang_anh_con_lai, function($anh) use ($mang_anh_xoa) {
                return !in_array(trim($anh), $mang_anh_xoa);
            });
        }
        $danh_sach_ten_anh_moi = $this->handleImageUpload();
        $mang_tong_hop = array_merge($mang_anh_con_lai, $danh_sach_ten_anh_moi);
        $mang_tong_hop = array_filter(array_map('trim', $mang_tong_hop));

        $chuoi_anh_phong = !empty($mang_tong_hop) ? implode(',', $mang_tong_hop) : 'default.jpg';
        if ($this->roomModel->updateRoom($id, $ten_phong, $tang, $gia_thue, $dien_tich, $so_nguoi_toi_da, $trang_thai, $mo_ta, $chuoi_anh_phong)) {
            $mang_thiet_bi = $_POST['thiet_bi'] ?? [];
            $this->roomModel->insertRoomEquipment($id, $mang_thiet_bi);
            header("Location: admin.php?controller=room&action=index&msg=updated");
            exit();
        }
        die("Lỗi: Không thể cập nhật dữ liệu vào Database.");
    }

  public function delete() {
  $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        die("Lỗi: ID không hợp lệ.");
    }
    $result = $this->roomModel->deleteRoom($id);
 if ($result === true) {
        echo "<script>alert('Xóa phòng thành công!'); window.location.href='admin.php?controller=room';</script>";
        exit();
    } elseif ($result === "cannot_delete_rented") {
        echo "<script>alert('Lỗi: Không thể xóa phòng này vì đang có hợp đồng hoạt động!'); window.history.back();</script>";
        exit();
    } else {
        echo "<script>alert('Lỗi: Không thể xóa phòng này, vui lòng thử lại sau.'); window.history.back();</script>";
        exit();
    }
}

    private function handleImageUpload() {
        $uploaded_files = [];
        $SO_ANH_TOI_DA = 4;
        if (!empty($_FILES['anh_phong']['name']) && is_array($_FILES['anh_phong']['name']) && $_FILES['anh_phong']['name'][0] !== "") {
$thu_muc_upload = $_SERVER['DOCUMENT_ROOT'] . "/QLPHONGTRO/public/assets/images/";
            if (!file_exists($thu_muc_upload)) mkdir($thu_muc_upload, 0777, true);
            $tong_so_file = count($_FILES['anh_phong']['name']);
            $vong_lap_toi_da = min($tong_so_file, $SO_ANH_TOI_DA);
            for ($key = 0; $key < $vong_lap_toi_da; $key++) {
                $tmp_name = $_FILES['anh_phong']['tmp_name'][$key];
                $error = $_FILES['anh_phong']['error'][$key];
                if (!empty($tmp_name) && $error === UPLOAD_ERR_OK) {
                    $ext = pathinfo($_FILES['anh_phong']['name'][$key], PATHINFO_EXTENSION);
                    $ten_file_moi = time() . "_" . rand(1000, 9999) . "." . $ext;    
                    if (move_uploaded_file($tmp_name, $thu_muc_upload . $ten_file_moi)) {
                        $uploaded_files[] = $ten_file_moi;
                    }
                }
            }
        }
        return $uploaded_files;
    }
  public function restore() {
    $id = (int)($_GET['id'] ?? 0);
    $result = $this->roomModel->restoreRoom($id);
    if ($result === true) {
        echo "<script>alert('Khôi phục phòng thành công!'); window.location.href='admin.php?controller=room&action=deleted_list';</script>";
    } elseif ($result === "duplicate_name") {
        echo "<script>alert('Lỗi: Đã có phòng hoạt động trùng tên này!'); window.history.back();</script>";
    } else {
        echo "<script>alert('Lỗi: Không thể khôi phục phòng.'); window.history.back();</script>";
    }
    exit;
} 
public function deleted_list() {
    $deletedRooms = $this->roomModel->getDeletedRooms();
    require_once 'views/admin/Room/deleted_list.php';
}
}
?>