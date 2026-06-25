

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý hóa đơn - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        /* CSS Card đổ bóng mịn đồng bộ hệ thống */
        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03), 0 1px 3px rgba(0, 0, 0, 0.02) !important;
            border-radius: 10px;
        }

        .title-icon {
            color: #0d6efd;
        }
        
    </style>
</head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
<body>


    <div class="card p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0 d-flex align-items-center">
                <i class="fa fa-receipt title-icon me-3"></i><b> Quản lý hóa đơn</b>
            </h2>
            <div class="d-flex gap-2">
                <button class="btn btn-success btn-sm"><i class="fa fa-file-excel me-2"></i> Xuất Excel</button>


                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTinhTien">
                    <i class="fa fa-layer-group me-2"></i> Lập hóa đơn
                </button>
                <?php include 'create.php';

                ?>

            </div>
        </div>

        <form id="form-generate-invoice" action="admin.php?controller=invoice&action=generateAll" method="POST" style="display: none;"></form>

        <?php if (isset($_SESSION['thong_bao'])): ?>
            <div class="alert <?= $_SESSION['loai_thong_bao'] ?> alert-dismissible fade show" role="alert">
                <strong>Thông báo:</strong> <?= $_SESSION['thong_bao'] ?>

                <?php if (!empty($_SESSION['danh_sach_loi'])): ?>
                    <ul class="mb-0 mt-2">
                        <li class="fw-bold">Các phòng cần kiểm tra lại:</li>
                        <?php foreach ($_SESSION['danh_sach_loi'] as $item): ?>
                            <li><?= htmlspecialchars($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php
            unset($_SESSION['thong_bao']);
            unset($_SESSION['danh_sach_loi']);
            unset($_SESSION['loai_thong_bao']);
            ?>
        <?php endif; ?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #34495e;">
            <div class="d-flex align-items-center">
                <i class="fa fa-file-invoice fa-2x opacity-50 me-3"></i>
                <div>
                    <h6 class="mb-0">Tổng hóa đơn</h6>
                    <h4 class="fw-bold mb-0"><?= number_format($thong_ke['tong_hoa_don'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #f39c12;">
            <div class="d-flex align-items-center">
                <i class="fa fa-clock fa-2x opacity-50 me-3"></i>
                <div>
                    <h6 class="mb-0">Chưa thanh toán</h6>
                    <h4 class="fw-bold mb-0"><?= number_format($thong_ke['chua_thanh_toan'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #e74c3c;">
            <div class="d-flex align-items-center">
                <i class="fa fa-exclamation-triangle fa-2x opacity-50 me-3"></i>
                <div>
                    <h6 class="mb-0">Quá hạn</h6>
                    <h4 class="fw-bold mb-0"><?= number_format($thong_ke['qua_han'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #27ae60;">
            <div class="d-flex align-items-center">
                <i class="fa fa-dollar-sign fa-2x opacity-50 me-3"></i>
                <div>
                    <h6 class="mb-0">Tổng doanh thu</h6>
                    <h4 class="fw-bold mb-0"><?= number_format($thong_ke['tong_doanh_thu'] ?? 0, 0, ',', '.') ?>đ</h4>
                </div>
            </div>
        </div>
    </div>
</div>

        <div class="mb-4">

       <form id="filterForm" method="GET" action="admin.php" class="row g-3">
                <input type="hidden" name="controller" value="invoice">
                <input type="hidden" name="action" value="index">

                <div class="col-md-2">
                    <p class="text-dark fw-semibold small mb-2">Trạng thái</p>
                    <select name="trang_thai" class="form-select form-select-sm">
                        <option value="">Tất cả trạng thái</option>
                        <option value="chua_thanh_toan" <?= ($filters['trang_thai'] == 'chua_thanh_toan') ? 'selected' : '' ?>>Chưa thanh toán</option>
                     
                        <option value="da_thanh_toan" <?= ($filters['trang_thai'] == 'da_thanh_toan') ? 'selected' : '' ?>>Đã thanh toán</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <p class="text-dark fw-semibold small mb-2">Tháng</p>
                    <select name="thang" class="form-select form-select-sm">
                        <option value="">Tất cả các tháng</option>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= ($filters['thang'] == $m) ? 'selected' : '' ?>>Tháng <?= $m ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <p class="text-dark fw-semibold small mb-2">Năm</p>
                    <select name="nam" class="form-select form-select-sm">
                        <option value="">Tất cả các năm</option>
                        <option value="2025" <?= ($filters['nam'] == '2025') ? 'selected' : '' ?>>2025</option>
                        <option value="2026" <?= ($filters['nam'] == '2026') ? 'selected' : '' ?>>2026</option>
                    </select>
                </div>

            <div class="col-md-2">
    <p class="text-dark fw-semibold small mb-2">Phòng</p>
    <select name="phong" class="form-select form-select-sm">
        <option value="">Tất cả các phòng</option>
        <?php if (!empty($phong_co_hop_dong)): ?>
            <?php foreach ($phong_co_hop_dong as $p): ?>
                <option value="<?= $p['id'] ?>" <?= (isset($filters['phong']) && $filters['phong'] == $p['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['ten_phong']) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</div>

                <div class="col-md-4">
                    <p class="text-dark fw-semibold small mb-2">Tìm kiếm</p>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên người thuê..." value="<?= htmlspecialchars($filters['search']) ?>">
                        <button class="btn btn-outline-secondary" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive border-top pt-2">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr style="letter-spacing: 0.5px;">
                        <th>Số hóa đơn</th>
                        <th>Phòng</th>
                        <th>Người thuê</th>
                        <th>Kỳ hóa đơn</th>
                        <th>Tổng tiền</th>
                     
                        <th>Trạng thái</th>
                        <th>Hạn thanh toán</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($danh_sach_hoa_don)): ?>
                       <?php foreach ($danh_sach_hoa_don as $hd): ?>
    <tr>
        <td class="fw-bold text-dark">HD-<?= $hd['nam'] . str_pad($hd['thang'], 2, '0', STR_PAD_LEFT) ?>-<?= str_pad($hd['id'], 3, '0', STR_PAD_LEFT) ?></td>
        <td><?= htmlspecialchars($hd['ten_phong']) ?></td>
        <td><?= htmlspecialchars($hd['ten_nguoi_thue'] ?? 'Chưa có') ?></td>
        <td><?= $hd['thang'] ?>/<?= $hd['nam'] ?></td>
        <?php 
    // Logic tính phí phạt ngay trong vòng lặp (giả sử $hd là biến đại diện cho từng hóa đơn)
    $today = new DateTime();
    $dueDate = new DateTime($hd['han_thanh_toan']);
    $phiPhat = ($today > $dueDate) ? 100000 : 0; // Phạt 100k nếu đã quá hạn
    $tongTienHienThi = $hd['tong_tien'] + $phiPhat;
?>

<td class="text-danger fw-bold">
    <?= number_format($tongTienHienThi, 0, ',', '.') ?>đ
    <?php if ($phiPhat > 0): ?>
        <br><small style="color: #6c757d; font-size: 10px;">(Đã gồm 100k phạt)</small>
    <?php endif; ?>
</td>

       <td>
        <?php 
// 1. Tính số ngày quá hạn ngay tại đây
$today = new DateTime();
$hanThanhToan = new DateTime($hd['han_thanh_toan']);
$soNgayTre = 0;

if ($hd['trang_thai'] !== 'da_thanh_toan' && $today > $hanThanhToan) {
    $soNgayTre = $today->diff($hanThanhToan)->days;
}
?>
    <?php if ($hd['trang_thai'] == 'da_thanh_toan'): ?>
        <span class="badge bg-success">Đã thanh toán</span>
<?php elseif ($soNgayTre > 0): ?>
    <span class="badge bg-danger">Quá hạn (<?= $soNgayTre ?> ngày)</span>
    <?php else: ?>
        <span class="badge bg-secondary">Chưa thanh toán</span>
    <?php endif; ?>
</td>

        <td><?= !empty($hd['han_thanh_toan']) ? date('d/m/Y', strtotime($hd['han_thanh_toan'])) : 'N/A' ?></td>
        <td>
            <div class="d-flex justify-content-center gap-1">
                <a href="javascript:void(0)" class="btn btn-sm btn-light text-primary" onclick="loadInvoiceDetail(<?= $hd['id'] ?>)">
                    <i class="fa fa-eye"></i>
                </a>
                
                <?php if ($hd['trang_thai'] !== 'da_thanh_toan'): ?>
              <a href="javascript:void(0)"
   class="btn btn-sm btn-light text-success btn-open-payment"
   data-id="<?= $hd['id'] ?>"
   data-ma="HD-<?= $hd['nam'] . str_pad($hd['thang'], 2, '0', STR_PAD_LEFT) ?>-<?= str_pad($hd['id'], 3, '0', STR_PAD_LEFT) ?>"
   data-ky="<?= $hd['thang'] . '/' . $hd['nam'] ?>"
   data-tong="<?= $hd['tong_tien'] ?>"
   data-dathanhtoan="<?= $hd['da_thanh_toan'] ?? 0 ?>"> <i class="fa fa-money-bill-wave"></i>
</a>
                <?php else: ?>
                    <span class="btn btn-sm btn-light text-secondary" title="Đã thanh toán đủ"><i class="fa fa-check-circle"></i></span>
                <?php endif; ?>
                
                <?php if ($hd['trang_thai'] !== 'da_thanh_toan'): ?>
                    <a href="javascript:void(0)" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteInvoice(<?= $hd['id'] ?>)">
                        <i class="fa fa-trash"></i>
                    </a>
                <?php endif; ?>
            </div>
        </td>
    </tr>
<?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-muted py-5">Chưa có dữ liệu hóa đơn.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="invoiceModalLabel"><i class="fa fa-receipt"></i> CHI TIẾT HÓA ĐƠN</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="invoiceDetailContent">
                </div>
            </div>
        </div>
    </div>
    <?php include 'payment_modal.php'; ?>

</body>

</html>
<script>

</script>

<script>
    $(document).ready(function() {
$(document).on('click', '.btn-open-payment', function(e) {
    e.preventDefault();

    var id = $(this).data('id');
    var ma = $(this).data('ma');
    var ky = $(this).data('ky');
    var tong = parseFloat($(this).data('tong')) || 0;
    var daThanhToan = parseFloat($(this).data('dathanhtoan')) || 0;
    
    var conLai = tong - daThanhToan;

    $('#modal_hoa_don_id').val(id);
    $('#modal_ma_hd').text(ma);
    $('#modal_ky_hoa_don').text(ky);
    
    $('#modal_tong_tien').text(tong.toLocaleString('vi-VN') + 'đ');
    $('#modal_da_thanh_toan').text(daThanhToan.toLocaleString('vi-VN') + 'đ');
    $('#modal_con_lai').text(conLai.toLocaleString('vi-VN') + 'đ');

    $('#modal_so_tien').val(conLai); 
    $('#max_val').text(conLai.toLocaleString('vi-VN') + 'đ');

    $('#paymentModal').modal('show');
});
    });
</script>
<script>
  function loadInvoiceDetail(id) {
    $('#invoiceDetailContent').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu...</div>');
    $('#invoiceModal').modal('show');

    $.ajax({
        url: 'admin.php',
        type: 'GET',
        data: {
            controller: 'invoice',
            action: 'viewInvoice',
            id: id
        },
        success: function(response) {
            $('#invoiceDetailContent').html(response);
            
            // KÍCH HOẠT QR NGAY SAU KHI HTML ĐƯỢC CHÈN VÀO
            // Kiểm tra xem hàm có tồn tại không trước khi gọi
            if (typeof window.loadPayOSQR === 'function') {
                setTimeout(function() {
                    window.loadPayOSQR();
                }, 500); // Đợi 500ms để đảm bảo ảnh đã tồn tại trong DOM
            } else {
                console.warn("Hàm loadPayOSQR chưa được định nghĩa!");
            }
        },
        error: function(xhr, status, error) {
            console.error("Lỗi AJAX:", error);
            $('#invoiceDetailContent').html('<p class="text-danger">Không thể tải chi tiết hóa đơn.</p>');
        }
    });
}
    function confirmDeleteInvoice(id) {
    Swal.fire({
        title: 'Bạn có chắc chắn muốn hủy?',
        text: "Hóa đơn sẽ được chuyển sang trạng thái đã hủy!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Đồng ý hủy',
        cancelButtonText: 'Không'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'admin.php?controller=invoice&action=delete&id=' + id;
        }
    });
}
</script>


