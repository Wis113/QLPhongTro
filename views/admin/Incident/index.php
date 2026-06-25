<?php // Thay vì dùng ../../, hãy dùng đường dẫn tuyệt đối từ gốc dự án

// File: helpers.php
if (!function_exists('getMucDoInfo')) {
    function getMucDoInfo($muc_do) {
        $map = [
            'thap'       => ['label' => 'Thấp',       'class' => 'bg-secondary'],
            'trung_binh' => ['label' => 'Trung bình', 'class' => 'bg-info text-dark'],
            'cao'        => ['label' => 'Cao',        'class' => 'bg-warning text-dark'],
            'khan_cap'   => ['label' => 'Khẩn cấp',   'class' => 'bg-danger']
        ];
        
        return $map[$muc_do] ?? ['label' => ucfirst($muc_do), 'class' => 'bg-secondary'];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sự cố - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between mb-4">
        <h3>Quản lý Sửa Chữa</h3>
 
    </div>
    <div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <div class="d-flex align-items-center">
                <i class="fa fa-list-ul fa-2x me-3"></i>
                <div>
                    <h6 class="mb-0">Tổng sự cố</h6>
                    <h4 class="fw-bold mb-0"><?= $total ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-warning text-dark">
            <div class="d-flex align-items-center">
                <i class="fa fa-bell fa-2x me-3"></i>
                <div>
                    <h6 class="mb-0">Sự cố mới</h6>
                    <h4 class="fw-bold mb-0"><?= $moi ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
            <div class="d-flex align-items-center">
                <i class="fa fa-spinner fa-2x me-3"></i>
                <div>
                    <h6 class="mb-0">Đang xử lý</h6>
                    <h4 class="fw-bold mb-0"><?= $dang_xu_ly ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle fa-2x me-3"></i>
                <div>
                    <h6 class="mb-0">Đã xong</h6>
                    <h4 class="fw-bold mb-0"><?= $da_xong ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

 <div class="card p-3 mb-4">
    <form method="GET" action="admin.php">
        <input type="hidden" name="controller" value="incident">
        <input type="hidden" name="action" value="index">
        
        <div class="row">
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary">Trạng thái</label>
                <select class="form-select" name="trang_thai" onchange="this.form.submit()">
                    <option value="">Tất cả</option>
                    <option value="cho_xu_ly" <?= ($_GET['trang_thai'] ?? '') == 'cho_xu_ly' ? 'selected' : '' ?>>Chờ xử lý</option>
                    <option value="dang_xu_ly" <?= ($_GET['trang_thai'] ?? '') == 'dang_xu_ly' ? 'selected' : '' ?>>Đang xử lý</option>
                    <option value="da_xu_ly" <?= ($_GET['trang_thai'] ?? '') == 'da_xu_ly' ? 'selected' : '' ?>>Đã xử lý</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary">Loại sự cố</label>
                <select class="form-select" name="loai_su_co" onchange="this.form.submit()">
                    <option value="">Tất cả</option>
                    <option value="dien/chay_no" <?= ($_GET['loai_su_co'] ?? '') == 'dien/chay_no' ? 'selected' : '' ?>>Điện/Cháy nổ</option>
                    <option value="nuoc" <?= ($_GET['loai_su_co'] ?? '') == 'nuoc' ? 'selected' : '' ?>>Nước</option>
                    <option value="dien_lanh" <?= ($_GET['loai_su_co'] ?? '') == 'dien_lanh' ? 'selected' : '' ?>>Điện lạnh</option>
                    <option value="thiet_bi_ve_sinh" <?= ($_GET['loai_su_co'] ?? '') == 'thiet_bi_ve_sinh' ? 'selected' : '' ?>>Thiết bị vệ sinh</option>
                    <option value="internet" <?= ($_GET['loai_su_co'] ?? '') == 'internet' ? 'selected' : '' ?>>Internet</option>
                    <option value="noi_that" <?= ($_GET['loai_su_co'] ?? '') == 'noi_that' ? 'selected' : '' ?>>Nội thất</option>
                    <option value="khac" <?= ($_GET['loai_su_co'] ?? '') == 'khac' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>
<div class="col-md-4">
    <label class="form-label fw-bold text-secondary">Phòng</label>
    <select class="form-select" name="phong_id" onchange="this.form.submit()">
        <option value="">Tất cả</option>
        <?php 
        // Kiểm tra biến tồn tại và không rỗng
        if (!empty($danh_sach_phong)): 
            foreach ($danh_sach_phong as $phong): ?>
                <option value="<?= $phong['phong_id'] ?>" <?= ($_GET['phong_id'] ?? '') == $phong['phong_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($phong['ten_phong']) ?>
                </option>
            <?php endforeach; 
        endif; ?>
    </select>
</div>
        </div>
    </form>
</div>

   <div class="card p-3">
      <table class="table align-middle">
    <thead class="table-light">
        <tr>
            <th>Phòng</th>
            <th>Người thuê</th>
            <th>Loại</th>
            <th>Tiêu đề</th>
            <th>Ngày tạo</th>
            <th>Mức độ</th> <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($incidents)): ?>
     <?php 
// Cập nhật lại mảng này để khớp với value trong thẻ <option>
$loai_map = [
    'dien/chay_no'      => 'Điện/Cháy nổ', 
    'nuoc'              => 'Nước', 
    'dien_lanh'         => 'Điện lạnh', 
    'thiet_bi_ve_sinh'  => 'Thiết bị vệ sinh', 
    'internet'          => 'Internet', 
    'noi_that'          => 'Nội thất', 
    'khac'              => 'Khác'
];
?>
           <?php foreach ($incidents as $row): 
    // Kiểm tra trạng thái quá hạn
    $isQuaHan = ($row['is_qua_han'] == 1);
?>
    <tr class="<?= $isQuaHan ? 'table-danger-custom' : '' ?>">
        <td><?= htmlspecialchars($row['ten_phong']) ?></td>
        <td><?= htmlspecialchars($row['ho_ten']) ?></td>
        <td>
            <span class="badge bg-info-subtle text-primary">
                <?= $loai_map[$row['loai_su_co']] ?? ucfirst($row['loai_su_co']) ?>
            </span>
        </td>
        <td>
            <?= htmlspecialchars($row['tieu_de']) ?>
            <?php if ($isQuaHan): ?>
                <br><span class="badge bg-danger badge-blink"><i class="fa fa-exclamation-circle"></i> QUÁ HẠN</span>
            <?php endif; ?>
        </td>
        <td><?= date('H:i d/m/Y', strtotime($row['ngay_bao_cao'])) ?></td>
        
        <td>
            <?php
            $p_colors = ['thap'=>'bg-secondary', 'trung_binh'=>'bg-info', 'cao'=>'bg-warning', 'khan_cap'=>'bg-danger'];
            $p_label = ['thap'=>'THẤP', 'trung_binh'=>'TRUNG BÌNH', 'cao'=>'CAO', 'khan_cap'=>'KHẨN CẤP'];
            $color = $p_colors[$row['muc_do_uu_tien']] ?? 'bg-secondary';
            ?>
            <span class="badge <?= $color ?>"><?= $p_label[$row['muc_do_uu_tien']] ?></span>
        </td>

        <td>
            <?php
            $s_colors = ['cho_xu_ly'=>'bg-warning text-dark', 'dang_xu_ly'=>'bg-primary', 'da_xu_ly'=>'bg-success'];
            $s_label = ['cho_xu_ly'=>'CHỜ XỬ LÝ', 'dang_xu_ly'=>'ĐANG XỬ LÝ', 'da_xu_ly'=>'ĐÃ XONG'];
            ?>
            <span class="badge <?= $s_colors[$row['trang_thai']] ?> rounded-pill"><?= $s_label[$row['trang_thai']] ?></span>
        </td>
        
        <td>
<button type="button" class="btn btn-link text-primary" 
        onclick="showDetail('admin.php?controller=incident&action=detail&id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['ten_phong']) ?>')">
    <i class="fa fa-eye"></i>
</button>
            <button type="button" class="btn btn-sm btn-link text-warning p-0" 
                onclick="editSuCo(<?= $row['id'] ?>, '<?= addslashes($row['trang_thai']) ?>', '<?= addslashes($row['muc_do_uu_tien']) ?>', <?= $row['chi_phi'] ?? 0 ?>, '<?= addslashes($row['ben_chiu_phi']) ?>', '<?= htmlspecialchars($row['mo_ta_phi'] ?? '') ?>')">
                <i class="fa fa-edit"></i>
            </button>
        </td>
    </tr>
<?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center py-4">
                    <div class="text-muted">
                    
                        <p>Hiện tại không có sự cố nào cần xử lý!</p>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
    </div>
</div><?php include 'edit.php'; ?>
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white" style="padding: 20px;">
                <div class="w-100">
                   <h4 class="modal-title fw-bold">
    <i class="fa-solid fa-clipboard-list me-2"></i> 
    Chi tiết sự cố <span id="modalTitleRoom"></span>
</h4>
                 
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0">
                <iframe id="iframeDetail" src="" style="width:100%; height: 500px; border:none;"></iframe>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="urgentReportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-danger text-white border-0">
        <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>CẢNH BÁO: SỰ CỐ KHẨN CẤP & QUÁ HẠN</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="d-flex gap-3 mb-3">
            <div class="alert alert-danger flex-fill m-0 py-2">Khẩn cấp: <span class="fw-bold"><?= $khancap_count ?></span></div>
            <div class="alert alert-warning flex-fill m-0 py-2">Quá hạn: <span class="fw-bold"><?= $quahan_count ?></span></div>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Phòng</th>
                    <th>Sự cố</th>
                    <th>Quá hạn sự cố</th>
                    <th>Liên hệ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($urgentReports as $r): ?>
                <tr>
                    <td class="fw-bold"><?= $r['ten_phong'] ?></td>
                    <td>
                        <?= $r['tieu_de'] ?> 
                        <?php 
                            $info = getMucDoInfo($r['muc_do_uu_tien']); 
                        ?>
                        <span class="badge <?= $info['class'] ?> text-white">
                            <?= $info['label'] ?>
                        </span>
                    </td>
                    
                    <td class="text-danger fw-bold"><?= $r['ngay_qua_han'] ?> ngày</td>
                    <td><small><?= $r['sdt_khach'] ?></small></td>
                    <td>
             <button type="button" class="btn btn-sm btn-link text-primary p-0" 
        onclick="openEditForm(<?= $r['id'] ?>, '<?= addslashes($r['trang_thai']) ?>', '<?= addslashes($r['muc_do_uu_tien']) ?>', <?= $r['chi_phi'] ?? 0 ?>, '<?= addslashes($r['ben_chiu_phi']) ?>', '<?= htmlspecialchars($r['mo_ta_phi'] ?? '') ?>')">
    <i class="fa fa-edit"></i>
</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
      </div>

      <div class="modal-footer border-0">
       
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Xem toàn bộ danh sách</button>
      </div>
    </div>
  </div>
</div>


<script>
function showDetail(url, tenPhong) {
    document.getElementById('modalTitleRoom').innerText = tenPhong;

    // 2. Cập nhật đường dẫn cho iframe
    document.getElementById('iframeDetail').src = url;

    // 3. Hiển thị modal
    var myModal = new bootstrap.Modal(document.getElementById('detailModal'));
    myModal.show();
}
</script>
<script>
<?php if (!empty($urgentReports)): ?>
$(document).ready(function() {
    var myModal = new bootstrap.Modal(document.getElementById('urgentReportModal'));
    myModal.show();
});
<?php endif; ?>
</script>
<script>
function openEditForm(id, trang_thai, muc_do, chi_phi, ben_chiu, mo_ta) {
    // 1. Đóng Modal Cảnh báo (Urgent Report Modal)
    var urgentModalEl = document.getElementById('urgentReportModal');
    var urgentModal = bootstrap.Modal.getInstance(urgentModalEl);
    if (urgentModal) {
        urgentModal.hide();
    }

    editSuCo(id, trang_thai, muc_do, chi_phi, ben_chiu, mo_ta);

    // 3. Hiển thị Modal cập nhật sự cố (Giả sử ID modal cập nhật của bạn là 'editModal')
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}
</script>
</body>