<?php
require_once __DIR__ . '/../Models/ReportModels.php';

class ReportController
{
    private $db;
    private $reportModel;

    public function __construct($db)
    {
        $this->db = $db;
        $this->reportModel = new ReportModel($db);
    }


    
    public function submit()
    {
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        if (!isset($_SESSION['user_id'])) {
            header("Location: admin.php?controller=auth&action=login");
            exit;
        }

        $mucDo = $this->tuDongPhanLoai($_POST['mo_ta'] ?? '', $_POST['loai_su_co'] ?? '');
        $thoiHan = $this->tinhThoiHanXuLy($mucDo);

        $data = [
            'phong_id' => $_SESSION['phong_id'],
            'nguoi_thue_id' => $_SESSION['nguoi_thue_id'],
            'user_id'  => $_SESSION['user_id'],
            'tieu_de'  => htmlspecialchars($_POST['tieu_de'] ?? 'Sự cố mới'),
            'loai_su_co' => $_POST['loai_su_co'] ?? 'khac',
            'mo_ta'    => htmlspecialchars($_POST['mo_ta'] ?? ''),
            'hinh_anh' => $this->xuLyUpload(),
            'muc_do'   => $mucDo,
            'thoi_han' => $thoiHan
        ];

        if ($this->reportModel->createReport($data)) {
            header("Location: admin.php?controller=report&action=list&status=success");
        } else {
            header("Location: admin.php?controller=report&action=list&status=error");
        }
    }

private function xuLyUpload()
{
    if (empty($_FILES["hinh_anh"]["name"][0])) return "";

    $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/QLPHONGTRO/public/assets/images/";

    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $uploadedFiles = [];
    
    foreach ($_FILES["hinh_anh"]["tmp_name"] as $key => $tmp_name) {
        if (!empty($tmp_name)) {
            $originalName = basename($_FILES["hinh_anh"]["name"][$key]);
            $cleanName = time() . "_" . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $originalName);
            
            if (move_uploaded_file($tmp_name, $targetDir . $cleanName)) {
                $uploadedFiles[] = $cleanName;
            }
        }
    }
    
    return implode(',', $uploadedFiles);
}


public function create() {
    require_once __DIR__ . '/../views/client/report/create.php';
}
 private function tinhThoiHanXuLy($mucDo)
{
    switch ($mucDo) {
        case 'khan_cap':   $hours = 2; break;
        case 'cao':        $hours = 12; break;
        case 'trung_binh': $hours = 48; break;
        case 'thap':       $hours = 120; break;
        default:           $hours = 48;
    }

    $date = new DateTime("now", new DateTimeZone('Asia/Ho_Chi_Minh'));
    
    $date->modify("+$hours hours");
    
    return $date->format('Y-m-d H:i:s');
}
    private function tuDongPhanLoai($moTa,$loaiSuCo)
    {
        $mapping = [
            'dien/chay_no'      => 'khan_cap',
            'nuoc'              => 'cao',
            'dien_lanh'         => 'cao',
            'thiet_bi_ve_sinh'  => 'cao',
            'internet'          => 'trung_binh',
            'noi_that'          => 'thap',
            'khac'              => 'trung_binh'
        ];
     if (strpos($moTa, 'cháy') !== false || strpos($moTa, 'nổ') !== false || strpos($moTa, 'gas') !== false || strpos($moTa, 'vỡ ống') !== false) {
        return 'khan_cap';
    }
     
        return $mapping[$loaiSuCo] ?? 'trung_binh';
    }
public function list()
{
    $nguoiThueId = $_SESSION['nguoi_thue_id'];
    
    $filters = [
        'trang_thai' => $_GET['trang_thai'] ?? '',
        'loai_su_co' => $_GET['loai_su_co'] ?? ''
    ];

    $reports = $this->reportModel->getMyReports($nguoiThueId, $filters);
    
    require_once $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/client/views/client/Report/index.php';
}
}
