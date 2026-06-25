<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #f4f7f6; font-size: 14px; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; color: white; }
        .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #3498db; color: white; }
        .main-content { margin-left: 240px; padding: 20px; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border-radius: 8px; }
        .table img { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; }
        .badge-trong { background-color: #d4edda; color: #155724; }
        .badge-dangthue { background-color: #cce5ff; color: #004085; }
        .form-control, .form-select { border-radius: 6px; padding: 0.6rem; border: 1px solid #ced4da; }
        
        .form-control:focus, .form-select:focus { border-color: #3498db; box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25); }
   
    .badge { padding: 0.5em 0.8em; font-weight: 500; border-radius: 50rem; font-size: 0.8rem;}
    .bg-cho_xu_ly { background-color: #ffc107; color: #000; } /* Vàng */
    .bg-dang_xu_ly { background-color: #0dcaf0; color: #fff; } /* Xanh dương sáng */
    .bg-da_xu_ly { background-color: #198754; color: #fff; }   /* Xanh lá */
    
    .table thead th { font-size: 0.85rem; letter-spacing: 0.5px; color: #6c757d; }
    .table tbody td { padding: 1rem 0.75rem; }

    </style>
</head>
     <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/client/main/main.php';?>
<body>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Báo Hỏng - Sửa Chữa</h3>
        <div>
            <a href="admin.php?controller=report&action=create" class="btn btn-primary px-4 shadow-sm">
                <i class="fa fa-plus me-2"></i> Báo hỏng mới
            </a>
         
        </div>
    </div>

 <div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center mb-3 text-muted">
            <i class="fa fa-filter me-2"></i> 
            <span class="fw-semibold text-dark">Bộ lọc</span>
        </div><form method="GET" action="admin.php">
    <input type="hidden" name="controller" value="report">
    <input type="hidden" name="action" value="list">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label text-dark fw-bold mb-1">Trạng thái</label>
            <select name="trang_thai" class="form-select border-secondary-subtle" onchange="this.form.submit()">
                <option value="">Tất cả</option>
                <option value="cho_xu_ly" <?= ($_GET['trang_thai'] ?? '') == 'cho_xu_ly' ? 'selected' : '' ?>>Chờ tiếp nhận</option>
                <option value="dang_xu_ly" <?= ($_GET['trang_thai'] ?? '') == 'dang_xu_ly' ? 'selected' : '' ?>>Đang xử lý</option>
                <option value="da_xu_ly" <?= ($_GET['trang_thai'] ?? '') == 'da_xu_ly' ? 'selected' : '' ?>>Đã hoàn thành</option>
            </select>
        </div>
        
        <div class="col-md-6">
            <label class="form-label text-dark fw-bold mb-1">Loại lỗi</label>
            <select name="loai_su_co" class="form-select border-secondary-subtle" onchange="this.form.submit()">
                <option value="">Tất cả</option>
                <option value="dien/chay_no" <?= ($_GET['loai_su_co'] ?? '') == 'dien/chay_no' ? 'selected' : '' ?>>Điện / Cháy nổ</option>
                <option value="nuoc" <?= ($_GET['loai_su_co'] ?? '') == 'nuoc' ? 'selected' : '' ?>>Nước</option>
                <option value="dien_lanh" <?= ($_GET['loai_su_co'] ?? '') == 'dien_lanh' ? 'selected' : '' ?>>Điện lạnh</option>
                <option value="thiet_bi_ve_sinh" <?= ($_GET['loai_su_co'] ?? '') == 'thiet_bi_ve_sinh' ? 'selected' : '' ?>>Thiết bị vệ sinh</option>
                <option value="internet" <?= ($_GET['loai_su_co'] ?? '') == 'internet' ? 'selected' : '' ?>>Internet</option>
                <option value="noi_that" <?= ($_GET['loai_su_co'] ?? '') == 'noi_that' ? 'selected' : '' ?>>Nội thất</option>
                <option value="khac" <?= ($_GET['loai_su_co'] ?? '') == 'khac' ? 'selected' : '' ?>>Khác</option>
            </select>
        </div>
    </div>
</form>
    </div>
</div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Lịch sử báo hỏng</h5>
        </div>
        <div class="table-responsive">
           <table class="table table-hover align-middle mb-0">
 <thead class="table-light">
    <tr>
        <th class="ps-5" style="width: 40%;">Tiêu đề</th> 
        <th style="width: 20%;">Loại</th>
        <th style="width: 20%;">Trạng thái</th>
        <th style="width: 20%;">Ngày tạo</th>
    </tr>
</thead>
    <tbody>
    <?php if (empty($reports)): ?>
    <tr>
        <td colspan="4" class="text-center py-5 text-muted">
            <div class="d-flex flex-column align-items-center">
                <i class="fa fa-inbox fa-3x mb-3 opacity-25"></i>
                <span class="fs-6">Chưa có yêu cầu sửa chữa nào</span>
            </div>
        </td>
    </tr>
<?php else: 
    $trangThaiMap = [
        'cho_xu_ly'  => 'Chờ xử lý',
        'dang_xu_ly' => 'Đang xử lý',
        'da_xu_ly'   => 'Đã hoàn thành'
    ];

    $loaiLoiMap = [
        'dien/chay_no'    => 'Điện / Cháy nổ',
        'nuoc'            => 'Nước',
        'dien_lanh'       => 'Điện lạnh',
        'thiet_bi_ve_sinh'=> 'Thiết bị vệ sinh',
        'internet'        => 'Internet',
        'noi_that'        => 'Nội thất',
        'khac'            => 'Khác'
    ];

    foreach ($reports as $r): 
        $trangThaiHienThi = $trangThaiMap[$r['trang_thai']] ?? ucfirst(str_replace('_', ' ', $r['trang_thai']));
        
        $loaiLoiHienThi = $loaiLoiMap[$r['loai_su_co']] ?? ucfirst($r['loai_su_co']);

        $statusClass = match($r['trang_thai']) {
            'cho_xu_ly'  => 'bg-warning text-dark',
            'dang_xu_ly' => 'bg-info text-white',
            'da_xu_ly'   => 'bg-success text-white',
            default      => 'bg-secondary text-white'
        };
?>
    <tr>
        <td class="ps-5 fw-bold text-dark align-middle">
            <?= htmlspecialchars($r['tieu_de']) ?>
        </td>
        <td class="align-middle">
            <?= htmlspecialchars($loaiLoiHienThi) ?>
        </td>
        <td class="align-middle">
            <span class="badge <?= $statusClass ?> rounded-pill px-3 py-2">
                <?= htmlspecialchars($trangThaiHienThi) ?>
            </span>
        </td>
        <td class="align-middle text-muted">
            <?= date('H:i, d/m/Y', strtotime($r['ngay_bao_cao'])) ?>
        </td>
    </tr>
<?php endforeach; endif; ?>
    </tbody>
</table>
        </div>
    </div>
</div></body>