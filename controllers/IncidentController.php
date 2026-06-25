<?php
require_once 'Models/IncidentModel.php';

class IncidentController
{
    private $model;
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new IncidentModel($db);
    }


    public function index()
    {
       $filter = [
        'trang_thai' => $_GET['trang_thai'] ?? '',
        'loai_su_co' => $_GET['loai_su_co'] ?? '',
        'phong_id'   => $_GET['phong_id']   ?? ''
    ];
        $incidents = $this->model->getAll($filter);
        $roomModel = new RoomModel($this->db); 
    $danh_sach_phong = $roomModel->getActiveContracts();
$total = count($incidents);
$moi = 0;
$dang_xu_ly = 0;
$da_xong = 0;
$urgentReports = $this->model->getUrgentReports(); 

    // Đảm bảo biến được khởi tạo là mảng rỗng nếu không có dữ liệu để tránh lỗi
    if (!isset($urgentReports)) {
        $urgentReports = [];
    }

    $khancap_count = 0;
    $quahan_count = 0;
    
    // Lặp qua danh sách đã lấy từ DB
    foreach($urgentReports as $r) {
        if($r['muc_do_uu_tien'] == 'khan_cap') $khancap_count++;
       if (!empty($r['thoi_han_xu_ly']) && strtotime($r['thoi_han_xu_ly']) < time() && $r['trang_thai'] != 'da_xu_ly') {
        $date1 = new DateTime($r['thoi_han_xu_ly']);
        $date2 = new DateTime();
        $r['ngay_qua_han'] = $date1->diff($date2)->days; // Tính số ngày chênh lệch
        $quahan_count++;
    } else {
        $r['ngay_qua_han'] = 0;
    }
    }

foreach ($incidents as $row) {
    if ($row['trang_thai'] == 'cho_xu_ly') $moi++;
    if ($row['trang_thai'] == 'dang_xu_ly') $dang_xu_ly++;
    if ($row['trang_thai'] == 'da_xu_ly') $da_xong++;
}

        require_once 'views/admin/Incident/index.php';
    }


  public function update()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = $_POST['id'];

        $data = [
            'trang_thai'   => $_POST['trang_thai'],
            'muc_do'       => $_POST['muc_do'],
            'chi_phi'      => !empty($_POST['chi_phi']) ? (float)$_POST['chi_phi'] : 0,
            'ben_chi_phi'  => !empty($_POST['ben_chi_phi']) ? $_POST['ben_chi_phi'] : null,
            'mo_ta'        => $_POST['mo_ta']
        ];

        try {
            $this->model->beginTransaction();

            $this->model->update($id, $data);

            $this->model->deletePhiPhatSinhBySuCo($id);

            if ($data['ben_chi_phi'] == 'nguoi_thue' && $data['chi_phi'] > 0) {
                $incident = $this->model->getById($id);
                if ($incident) {
                    $this->model->addPhiPhatSinh([
                        'su_co_id'      => $id,
                        'nguoi_thue_id' => $incident['nguoi_thue_id'],
                        'mo_ta'         => "Phí đền bù: " . trim($data['mo_ta']),
                        'so_tien'       => $data['chi_phi']
                    ]);
                }
            } 

            $this->model->commit();
            header("Location: admin.php?controller=incident&action=index&msg=success");
            exit;
        } catch (Exception $e) {
            $this->model->rollBack();
            echo "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
    public function detail()
{
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $incident = $this->model->getById($id);

        if ($incident) {
            require_once 'views/admin/Incident/detail.php';
        } else {
            echo "Không tìm thấy sự cố.";
        }
    }
}


}
