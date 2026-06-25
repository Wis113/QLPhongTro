<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý thiết bị - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #f4f7f6; font-size: 14px; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; color: white; }
     .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1a252f; color: #3498db; font-weight: bold; }
        .main-content { margin-left: 240px; padding: 20px; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border-radius: 8px; }
        
        .form-control, .form-select { border-radius: 6px; padding: 0.6rem; border: 1px solid #ced4da; }
        .form-control:focus, .form-select:focus { border-color: #3498db; box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25); }
        .img-thumbnail-custom { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
    </style>
</head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
<body>

  

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="fa fa-couch text-primary me-2"></i>Quản lý thiết bị</h4>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalThemThietBi">
                        <i class="fa fa-plus"></i> Thêm thiết bị
                    </button>
                </div>
            </div>

            <form method="GET" action="admin.php" id="form-filter">
                <input type="hidden" name="controller" value="equipment">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-secondary">Lọc theo loại thiết bị</label>
                        <select class="form-select form-select-sm" name="loai_thiet_bi" onchange="this.form.submit()">
                            <option value="">Tất cả loại</option>
                            <option value="Nội thất" <?= (isset($_GET['loai_thiet_bi']) && $_GET['loai_thiet_bi'] == 'Nội thất') ? 'selected' : '' ?>>Nội thất</option>
                            <option value="Điện lạnh" <?= (isset($_GET['loai_thiet_bi']) && $_GET['loai_thiet_bi'] == 'Điện lạnh') ? 'selected' : '' ?>>Điện lạnh</option>
                            <option value="Điện tử" <?= (isset($_GET['loai_thiet_bi']) && $_GET['loai_thiet_bi'] == 'Điện tử') ? 'selected' : '' ?>>Điện tử</option>
                              <option value="Công nghệ" <?= (isset($_GET['loai_thiet_bi']) && $_GET['loai_thiet_bi'] == 'Công nghệ') ? 'selected' : '' ?>>Công nghệ</option>
                               <option value="Vệ sinh" <?= (isset($_GET['loai_thiet_bi']) && $_GET['loai_thiet_bi'] == 'Vệ sinh') ? 'selected' : '' ?>>Vệ sinh</option>
                        </select>
                    </div>
                  
                </div>
            </form> <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light text-nowrap">
            <tr>
                <th style="width: 3%; text-align: center;">STT</th>
                <th style="width: 15%; text-align: center;">Hình ảnh</th>
                <th style="width: 15%;">Tên thiết bị</th>
                <th style="width: 15%;">Loại</th>
                <th style="width: 30%;">Mô tả</th>
                <th style="width: 17%; text-align: center;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($danh_sach_thiet_bi)) {
                $stt = 1;
                foreach ($danh_sach_thiet_bi as $row) {
            ?>
                <tr>
                    <td class="text-center fw-bold text-secondary"><?php echo $stt++; ?></td>
                    
                <td class="text-center align-middle">
    <?php 
        $ten_file_anh = (!empty($row['hinh_anh'])) ? htmlspecialchars($row['hinh_anh']) : 'default-equip.jpg';
        
        $url_anh_thuc_te = 'public/assets/images/' . $ten_file_anh;
    ?>
    <img src="<?php echo $url_anh_thuc_te; ?>" 
         alt="Thiết bị"
         class="rounded-3 border shadow-sm" 
         style="width: 70px; height: 70px; object-fit: cover;"
         onerror="this.onerror=null; this.src='public/assets/images/default-equip.jpg';">
</td>
                    
                    <td><strong class="text-dark"><?php echo htmlspecialchars($row['ten_thiet_bi']); ?></strong></td>
                    
                    <td><span class="badge bg-secondary px-2.5 py-1.5"><?php echo htmlspecialchars($row['loai_thiet_bi']); ?></span></td>
                    
                  <td title="<?php echo htmlspecialchars($row['mo_ta']); ?>" style="cursor: help;">
    <div style="max-width: 320px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; white-space: normal; line-height: 1.6;">
        <?php echo !empty($row['mo_ta']) ? htmlspecialchars($row['mo_ta']) : '<em class="text-muted">Không có mô tả</em>'; ?>
    </div>
</td>
                    
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                          <button class="btn btn-warning btn-sm text-white btn-edit" 
        data-id="<?php echo $row['id']; ?>" 
        onclick="openEditModal(<?php echo $row['id']; ?>)" 
        title="Sửa">
    <i class="fa fa-edit"></i>
</button>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['ten_thiet_bi']); ?>" title="Xóa">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo '<tr><td colspan="6" class="text-center py-4 text-muted"><i class="fa fa-box-open me-2"></i>Không tìm thấy thiết bị nào phù hợp với bộ lọc.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>
        </div>
    </div>

    <?php include 'create.php'; ?>
    <div id="vung_chua_modal_sua"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Kiểm tra thông báo trạng thái từ URL
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');
        
        if (msg === 'success' || msg === 'updated') {
            let titleText = msg === 'success' ? 'Thêm thiết bị thành công!' : 'Cập nhật thành công!';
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
            window.history.replaceState({}, document.title, window.location.pathname + '?controller=equipment');
        }

        $(document).on('click', '.btn-delete', function() {
            const id = $(this).attr('data-id');
            const name = $(this).attr('data-name');

            Swal.fire({
                title: 'Xác nhận xóa?',
                text: "Bạn có chắc muốn xóa thiết bị [" + name + "] không? Hành động này không thể hoàn tác!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Đồng ý xóa',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                     window.location.href = 'admin.php?controller=equipment&action=delete&id=' + id;
                }
            });
        });
    });


function openEditModal(id) {
    $.ajax({
        url: 'admin.php?controller=equipment&action=edit',
        type: 'GET',
        data: { id: id },
        success: function(response) {
            $('#vung_chua_modal_sua').empty().html(response);
            
            var modalElement = document.getElementById('modalSuaThietBi');
            if (modalElement) {
                var myModal = new bootstrap.Modal(modalElement);
                myModal.show();
            } else {
                console.error("Không tìm thấy thẻ có ID 'modalSuaThietBi' trong file edit.php trả về!");
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: 'Có lỗi xảy ra, không thể tải dữ liệu thiết bị!'
            });
        }
    });
}
    </script>
</body>
</html>