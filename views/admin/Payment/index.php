<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - iROOM</title>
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
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quản lý thanh toán</h3>
      
    </div>

 <div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #7f8c8d;">
            <div class="d-flex align-items-center">
                <i class="fa fa-receipt fa-2x opacity-50 me-3"></i>
                <div>
                    <small class="text-uppercase fw-bold">Tổng giao dịch</small>
                    <h4 class="mb-0 fw-bold"><?= $summary['tong_giao_dich'] ?? 0 ?></h4>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #34495e;">
            <div class="d-flex align-items-center">
                <i class="fa fa-money-bill-wave fa-2x opacity-50 me-3"></i>
                <div>
                    <small class="text-uppercase fw-bold">Tiền mặt</small>
                    <h4 class="mb-0 fw-bold"><?= number_format($summary['tong_tien_mat'] ?? 0) ?>đ</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #3498db;">
            <div class="d-flex align-items-center">
                <i class="fa fa-university fa-2x opacity-50 me-3"></i>
                <div>
                    <small class="text-uppercase fw-bold">Chuyển khoản</small>
                    <h4 class="mb-0 fw-bold"><?= number_format($summary['tong_chuyen_khoan'] ?? 0) ?>đ</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-white" style="background-color: #27ae60;">
            <div class="d-flex align-items-center">
                <i class="fa fa-chart-line fa-2x opacity-50 me-3"></i>
                <div>
                    <small class="text-uppercase fw-bold">Tổng doanh thu</small>
                    <h4 class="mb-0 fw-bold"><?= number_format($summary['tong_doanh_thu'] ?? 0) ?>đ</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <div class="d-flex align-items-center mb-3">
            <h6 class="mb-0 text-primary fw-bold"><i class="fa fa-filter me-2"></i>Bộ lọc tìm kiếm</h6>
        </div>
        
        <form method="GET" action="admin.php" class="row g-2 align-items-end">
            <input type="hidden" name="controller" value="payment">
            <input type="hidden" name="action" value="index">
            
            <div class="col-md-3">
                <label class="form-label small text-muted">Phương thức</label>
                <select name="phuong_thuc" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="tien_mat" <?= ($_GET['phuong_thuc'] ?? '') == 'tien_mat' ? 'selected' : '' ?>>Tiền mặt</option>
                    <option value="chuyen_khoan" <?= ($_GET['phuong_thuc'] ?? '') == 'chuyen_khoan' ? 'selected' : '' ?>>Chuyển khoản</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label small text-muted">Ngày thanh toán</label>
                <input type="date" name="ngay_thanh_toan" class="form-control form-control-sm" value="<?= $_GET['ngay_thanh_toan'] ?? '' ?>">
            </div>
            
            <div class="col-md-3">
                <label class="form-label small text-muted">Tên phòng</label>
                <input type="text" name="ten_phong" class="form-control form-control-sm" placeholder="VD: Phòng 101" value="<?= htmlspecialchars($_GET['ten_phong'] ?? '') ?>">
            </div>
            
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="fa fa-search"></i> Lọc
                    </button>
                    <a href="admin.php?controller=payment&action=index" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-sync"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Hóa đơn</th>
                        <th>Số tiền</th>
                        <th>Phương thức</th>
                        <th>Thông tin giao dịch</th>
                        <th>Ngày thanh toán</th>
                        <th>Ghi chú</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><strong><?= $p['ma_hd'] ?></strong><br><small><?= $p['ten_phong'] ?></small></td>
                        <td><?= number_format($p['so_tien']) ?>đ</td>
                        <td>
                      <?php
    $ten_phuong_thuc = ($p['phuong_thuc'] == 'tien_mat') ? 'Tiền mặt' : 'Chuyển khoản';
    $mau_nen = ($p['phuong_thuc'] == 'tien_mat') ? 'bg-dark' : 'bg-primary';
?>

<span class="badge <?= $mau_nen ?>">
    <?= $ten_phuong_thuc ?>
</span>
                        </td>
                        <td>
                            <?= $p['ngan_hang'] ? $p['ngan_hang'] . '<br>' . $p['ma_giao_dich'] : '-' ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($p['ngay_thanh_toan'])) ?></td>
                        <td><?= $p['ghi_chu'] ?></td>
                        <td>
                       <a href="javascript:void(0)" 
   class="btn btn-sm btn-outline-secondary view-payment-detail" 
   data-id="<?= $p['hoa_don_id'] ?>" 
   data-bs-toggle="modal" 
   data-bs-target="#paymentDetailModal">
   <i class="fas fa-eye"></i>
</a>
                          
                          
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="paymentDetailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Chi tiết lịch sử thanh toán</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modal-payment-content">
        <div class="text-center">Đang tải dữ liệu...</div>
      </div>
    </div>
  </div>
</div>
</body>
<script>
$(document).ready(function() {
    $('.view-payment-detail').click(function() {
        var hoaDonId = $(this).data('id');
        
        // Gọi AJAX tới Controller
        $.ajax({
            url: 'admin.php',
            type: 'GET',
            data: {
                controller: 'payment',
                action: 'getPaymentDetails', 
                hoa_don_id: hoaDonId
            },
            success: function(response) {
                $('#modal-payment-content').html(response);
            },
            error: function() {
                $('#modal-payment-content').html('<p class="text-danger">Lỗi tải dữ liệu!</p>');
            }
        });
    });
});
</script>