<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phòng - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   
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
    </style>
</head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
<body>

   

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
             <h4 class="mb-0">
  <i class="fa fa-house me-2" style="color: #3498db;"></i><b>Quản lý Phòng</b>
</h4>
                <div>
                  
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalThemPhong">
                        <i class="fa fa-plus"></i> Thêm phòng
                    </button>
                </div>
            </div>

        <form method="GET" action="admin.php" id="form-filter">
    
    <input type="hidden" name="controller" value="room">

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold text-secondary">Tầng</label>
            <select class="form-select form-select-sm" name="tang" onchange="this.form.submit()">
                <option value="">Tất cả</option>
                <?php 
                for ($i = 1; $i <= 5; $i++) {
                    $selected = (isset($_GET['tang']) && $_GET['tang'] == $i) ? 'selected' : '';
                    echo "<option value='$i' $selected>Tầng $i</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-bold text-secondary">Trạng thái</label>
            <select class="form-select form-select-sm" name="trang_thai" onchange="this.form.submit()">
                <option value="">Tất cả</option>
                <option value="Trống" <?= (isset($_GET['trang_thai']) && $_GET['trang_thai'] == 'Trống') ? 'selected' : '' ?>>Trống</option>
                <option value="Đang thuê" <?= (isset($_GET['trang_thai']) && $_GET['trang_thai'] == 'Đang thuê') ? 'selected' : '' ?>>Đang thuê</option>
                <option value="Bảo trì" <?= (isset($_GET['trang_thai']) && $_GET['trang_thai'] == 'Bảo trì') ? 'selected' : '' ?>>Bảo trì</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-bold text-secondary">Khoảng giá thuê</label>
            <select class="form-select form-select-sm" id="filter-gia" name="gia" onchange="this.form.submit()">
                <option value="">Tất cả các giá</option>
                <option value="duoi-2tr" <?= (isset($_GET['gia']) && $_GET['gia'] == 'duoi-2tr') ? 'selected' : '' ?>>Dưới 2.000.000 VNĐ</option>
                <option value="2tr-3tr" <?= (isset($_GET['gia']) && $_GET['gia'] == '2tr-3tr') ? 'selected' : '' ?>>2.000.000 - 3.000.000 VNĐ</option>
                <option value="tren-3tr" <?= (isset($_GET['gia']) && $_GET['gia'] == 'tren-3tr') ? 'selected' : '' ?>>Trên 3.000.000 VNĐ</option>
            </select>
        </div>
    </div>
</form>
           

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Ảnh</th>
                            <th>Số phòng</th>
                            <th>Tầng</th>
                            <th>Giá (VNĐ)</th>
                            <th>Diện tích</th>
                            <th>Trạng thái</th>
                            <th>Người thuê</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (!isset($danh_sach_phong) || $danh_sach_phong === false) {
                        echo '<tr><td colspan="8" class="text-danger text-center">Lỗi tải dữ liệu cơ sở dữ liệu hoặc chưa truyền biến dữ liệu.</td></tr>';
                    } else if (count($danh_sach_phong) > 0) {
                        foreach ($danh_sach_phong as $row) {
$trang_thai_check = mb_strtolower(trim($row['trang_thai']), 'UTF-8');

if ($trang_thai_check == 'trống' || $trang_thai_check == 'trong') {
    $status_class = 'badge-trong';
    $status_text = 'TRỐNG';
} elseif ($trang_thai_check == 'bảo trì' || $trang_thai_check == 'bao tri') {
    $status_class = 'bg-warning text-dark'; 
    $status_text = 'BẢO TRÌ';
} else {
    $status_class = 'badge-dangthue';
    $status_text = 'ĐANG THUÊ';
}
                            
                            $chuoi_anh = $row['anh_phong'] ?? '';
                            $mang_anh = explode(',', $chuoi_anh);
                            $anh_dau_tien = !empty($mang_anh[0]) ? $mang_anh[0] : 'default.jpg';
                            ?>
                            <tr>
                               <td>
  <img src="public/assets/images/<?php echo trim($anh_dau_tien); ?>"
         class="rounded" 
         style="width: 60px; height: 60px; object-fit: cover; border: 1px solid #ddd;">
</td>
                                <td><strong><?php echo htmlspecialchars($row['ten_phong']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['tang']); ?></td>
                                <td><?php echo number_format($row['gia_thue'], 0, ',', '.') . " VNĐ/tháng"; ?></td>
                                <td><?php echo htmlspecialchars($row['dien_tich']); ?> m²
                                <div class="text-muted small" style="font-size: 12px;">
        <i class="fa fa-users me-1"></i>Tối đa: <?php echo $row['so_nguoi_toi_da']; ?> người
    </div></td>
                                <td><span class="badge <?php echo $status_class; ?> border"><?php echo $status_text; ?></span></td>
                                <td><?php echo htmlspecialchars($row['ten_nguoi_thue'] ?? '-'); ?></td>
                                <td>
                                    <button class="btn btn-outline-info btn-sm" onclick="viewDetail(<?php echo $row['id']; ?>)"><i class="fa fa-eye"></i></button>
                                    <button class="btn btn-outline-warning btn-sm" onclick="openEditModal(<?php echo $row['id']; ?>)"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-outline-danger btn-sm btn-delete" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['ten_phong']); ?>"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center py-4 text-muted">Hiện tại chưa có phòng nào.</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include 'create.php'; ?>
<div id="vung_chua_modal_sua"></div>
    

    <div class="modal fade" id="modalChiTiet" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
<div class="modal-header bg-primary-subtle border-0 py-3">
    <h5 class="modal-title fw-bold text-primary" id="detailTitle">
        <i class="bi bi-eye-fill me-2"></i> Chi tiết phòng
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
                <div class="modal-body" id="detailContent">
                    </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // 1. Kiểm tra thông báo trên URL bằng SweetAlert
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');
        
        if (msg === 'success' || msg === 'updated') {
            let titleText = msg === 'success' ? 'Tạo phòng thành công!' : 'Cập nhật thành công!';
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: titleText,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        $(document).on('submit', '#formThemPhong, #formSuaPhong', function(e) {
            let form = $(this);
            let giaThueRaw = form.find('input[name="gia_thue"]').val() || "0";
            let giaThue = parseInt(giaThueRaw.replace(/,/g, '')) || 0;
            
            let inputCoc = form.find('input[name="tien_coc_niem_yet"], input[name="tien_coc"]');
            let tienCocRaw = inputCoc.val() || "0";
            let tienCoc = parseInt(tienCocRaw.replace(/,/g, '')) || 0;

            if (tienCoc > giaThue) {
                e.preventDefault(); 
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi nhập liệu',
                    text: 'Tiền cọc không được lớn hơn giá thuê!',
                    confirmButtonColor: '#e74c3c'
                });
                inputCoc.focus();
            }
        });

        $(document).on('click', '.btn-delete', function() {
            const id = $(this).attr('data-id');
            const name = $(this).attr('data-name');

            Swal.fire({
                title: 'Xác nhận xóa?',
                text: "Bạn có chắc muốn xóa " + name + " không? Hành động này không thể hoàn tác!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Đồng ý xóa',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = 'admin.php?controller=room&action=delete&id=' + id;
                }
            });
        });
        $(document).on('input', '.format-currency', function() {
            let val = $(this).val().replace(/[^0-9]/g, '');
            if (val !== '') {
                $(this).val(parseInt(val).toLocaleString('en-US'));
            }
        });
    });

  function viewDetail(id) {
    fetch('admin.php?controller=room&action=detail&id=' + id)
        .then(response => response.text())
        .then(data => {
            document.getElementById('detailContent').innerHTML = data;
            const btn = document.querySelector(`button[onclick="viewDetail(${id})"]`);
            const roomName = btn.closest('tr').cells[1].innerText;
            document.getElementById('detailTitle').innerText = "Chi tiết phòng " + roomName;
            
            new bootstrap.Modal(document.getElementById('modalChiTiet')).show();
        })
        .catch(error => {
            console.error('Lỗi AJAX:', error);
            alert('Không thể tải thông tin chi tiết phòng!');
        });
}


   function openEditModal(id) {
    $.ajax({
        url: 'admin.php', 
        type: 'GET',
        data: { 
            controller: 'room',
            action: 'edit',
            id: id 
        },
        success: function(data) {
            $('#vung_chua_modal_sua').html(data);
            
            $('#vung_chua_modal_sua').on('input', '.format-currency', function() {
                let val = $(this).val().replace(/[^0-9]/g, '');
                if (val !== '') {
                    $(this).val(parseInt(val).toLocaleString('en-US'));
                }
            });
       
            $('#vung_chua_modal_sua').on('change', '.check-thiet-bi', function() {
                const parentBox = $(this).closest('.box-thiet-bi');
                const configZone = parentBox.find('.vung-cau-hinh-tb');
                const fields = configZone.find('input, select');
                
                if (this.checked) {
                    parentBox.addClass('border-primary bg-light-subtle');
                    configZone.css({'opacity': '1', 'pointer-events': 'auto'});
                    fields.removeAttr('disabled'); 
                } else {
                    parentBox.removeClass('border-primary bg-light-subtle');
                    configZone.css({'opacity': '0.5', 'pointer-events': 'none'});
                    fields.attr('disabled', 'true'); 
                }
            });

            $('#vung_chua_modal_sua').on('submit', '#formSuaPhong', function(e) {
                const checkboxes = this.querySelectorAll('.check-thiet-bi');
                checkboxes.forEach(chk => {
                    if (chk.checked) {
                        const parentBox = chk.closest('.box-thiet-bi');
                        const fields = parentBox.querySelectorAll('.vung-cau-hinh-tb input, .vung-cau-hinh-tb select');
                        fields.forEach(f => f.removeAttribute('disabled'));
                    }
                });
            });
       
            var myModal = new bootstrap.Modal(document.getElementById('modalSuaPhong'));
            myModal.show();
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi hệ thống',
                text: 'Không thể tải dữ liệu chỉnh sửa phòng!'
            });
        }
    });
}
    </script>
</body>
</html>