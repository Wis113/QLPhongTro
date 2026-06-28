

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sự cố - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/QLPHONGTRO/public/assets/css/responsive.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <style>
        body {
            background-color: #f4f7f6;
            font-size: 14px;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #2c3e50;
            position: fixed;
            color: white;
        }

        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            border-bottom: 1px solid #34495e;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #3498db;
            color: white;
        }

        .main-content {
            margin-left: 240px;
            padding: 20px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03), 0 1px 3px rgba(0, 0, 0, 0.02) !important;
            border-radius: 10px;
        }

        .title-icon {
            color: #0d6efd;
        }
     
    /* Làm nổi bật hàng bị quá hạn */
    .table-danger-custom {
        background-color: #fff1f0 !important;
        border-left: 5px solid #dc3545;
    }
    /* Hiệu ứng rung nhẹ cho badge quá hạn */
    .badge-blink {
        animation: pulse-red 2s infinite;
    }
    @keyframes pulse-red {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    </style>
</head>
<body>
   

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12"> 
            <div class="card shadow-sm">
                
                <div class="container-fluid py-3">
                    <div class="mb-4" style="margin-left:20px">
                        <h6 class="text-secondary mb-3" style="letter-spacing: 0.5px; font-weight: 700;">Thông tin chung</h6>
                        <div class="row">
                            <div class="col-6">
                                <p class="mb-0 text-muted small">Phòng</p>
                                <p class="fw-bold fs-6"><?= htmlspecialchars($incident['ten_phong']) ?></p>
                            </div>
                            <div class="col-6">
                                <p class="mb-0 text-muted small">Người thuê</p>
                                <p class="fw-bold fs-6"><?= htmlspecialchars($incident['ten_nguoi_thue']) ?></p>
                            </div>
                        </div>
                        <div class="row mt-2">
                          <?php
// 1. Định nghĩa từ điển chuyển đổi cho Loại sự cố
$mapLoaiSuCo = [
    'dien/chay_no'      => 'Điện / Cháy nổ',
    'nuoc'              => 'Nước',
    'dien_lanh'         => 'Điện lạnh',
    'thiet_bi_ve_sinh'  => 'Thiết bị vệ sinh',
    'internet'          => 'Internet',
    'noi_that'          => 'Nội thất',
    'khac'              => 'Khác'
];

$tenLoaiSuCo = $mapLoaiSuCo[$incident['loai_su_co']] ?? str_replace('_', ' ', ucfirst($incident['loai_su_co']));
?>

<div class="col-6">
    <p class="mb-0 text-muted small">Loại sự cố</p>
    <p class="fw-bold fs-6"><?= htmlspecialchars($tenLoaiSuCo) ?></p>
</div>
                    <div class="col-6">
    <p class="mb-0 text-muted small">Trạng thái</p>
    <?php
    switch ($incident['trang_thai']) {
        case 'da_xu_ly':
            $label = 'Đã xử lý';
            $class = 'bg-success'; 
            break;
        case 'dang_xu_ly':
            $label = 'Đang xử lý';
            $class = 'bg-primary'; 
            break;
        case 'cho_xu_ly':
        default:
            $label = 'Chờ xử lý';
            $class = 'bg-warning text-dark'; 
            break;
    }
    ?>
    <span class="badge rounded-pill <?= $class ?>">
        <?= $label ?>
    </span>
</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-secondary small mb-2">Mô tả sự cố</label>
                        <div class="description-box p-3 bg-light rounded border">
                            <?= nl2br(htmlspecialchars($incident['mo_ta'])) ?>
                        </div>
                    </div>

               <?php 
$rawData = $incident['hinh_anh'] ?? '';
$danhSachAnh = array_filter(explode(',', $rawData), function($value) {
    return !empty(trim($value));
});

if (!empty($danhSachAnh)): ?>
    <div class="mb-4">
        <label class="text-secondary small mb-2" >Hình ảnh đính kèm</label><br>
        <div class="d-flex flex-wrap gap-2" style="margin-top:10px">
            <?php foreach ($danhSachAnh as $tenAnh): 
                $tenAnh = trim($tenAnh); 
            ?>
                <img src="/QLPHONGTRO/public/assets/images/<?= htmlspecialchars($tenAnh) ?>" 
                     class="img-fluid rounded border" 
                     style="width: 150px; height: 150px; object-fit: cover;" 
                     alt="Sự cố">
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
                </div>

             
            </div>
        </div>
    </div>
</div></body>