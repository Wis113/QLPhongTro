<?php
// Trỏ ngược ra ngoài 1 cấp (hoặc tùy cấu trúc folder của bạn) để tìm thư mục Models
require_once __DIR__ . '/../Models/HomeModels.php';

class HomeController
{
    private $model;
    public function __construct($db)
    {
        $this->model = new HomeModel($db);
    }

    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: login.php');
            exit();
        }
        $phong = $this->model->getPhongDangThue($userId);
        $hopDong = $this->model->getHopDongDangThue($userId);
        $hoaDon = $this->model->getHoaDonChuaThanhToan($userId);
        $so_luong_thanh_vien = 0;
        $so_luong_xe = 0;
    if ($hopDong) {
        $so_luong_thanh_vien = $this->model->getSoLuongThanhVien($hopDong['id']);
        $so_luong_xe = $this->model->getSoLuongXe($hopDong['id']);
    }

require_once $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/client/views/client/Home/index.php';
    }

         public function viewContract()
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: login.php');
            exit();
        }
 
        $hd = $this->model->getHopDongChiTiet($userId);
 
        require_once $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/client/views/client/Home/viewcontract.php';
        exit();
    }
}
