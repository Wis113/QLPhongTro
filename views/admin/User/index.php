<?php
function hien_thi_vai_tro_he_thong(string $vai_tro): string {
    $ban_do = [
        'admin'      => ['Admin',       'bg-danger'],
        'nguoi_thue' => ['Người thuê',  'bg-info'],
    ];
    $it = $ban_do[strtolower(trim($vai_tro))] ?? [$vai_tro, 'bg-secondary'];
    return '<span class="badge ' . $it[1] . '">' . htmlspecialchars($it[0]) . '</span>';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý tài khoản - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f7f6; font-size: 14px; margin: 0; padding: 0; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; top: 0; left: 0; color: white; z-index: 1000; overflow-y: auto; }
        .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; display: block; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #3498db; color: white; }
        .main-content { margin-left: 240px; padding: 20px; min-height: 100vh; width: calc(100% - 240px); }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
    </style>
</head>
<body>

<div class="d-flex w-100">
     <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
    
    <div class="flex-grow-1">
        
        <div class="card border-0 shadow-sm p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="fw-bold mb-0">👥 <?php echo $page_title ?? 'Quản lý tài khoản người dùng'; ?></h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalThemUser">
                    <i class="fa fa-plus me-1"></i> Thêm tài khoản
                </button>
            </div>
        </div>

        <form method="GET" action="admin.php" class="row g-2 mb-3">
            <input type="hidden" name="controller" value="user">
            
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên, email, sđt... " value="<?php echo htmlspecialchars($search ?? ''); ?>">
            </div>
            
            <div class="col-md-3">
                <select name="vai_tro" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="admin" <?php echo ($role ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="nguoi_thue" <?php echo ($role ?? '') === 'nguoi_thue' ? 'selected' : ''; ?>>Người thuê</option>
                </select>
            </div>
            
            <div class="col-md-4">
                <select name="sap_xep" class="form-select" onchange="this.form.submit()">
                    <option value="id_desc" <?php echo ($sort ?? '') === 'id_desc' ? 'selected' : ''; ?>>Mới nhất</option>
                    <option value="ten_az" <?php echo ($sort ?? '') === 'ten_az' ? 'selected' : ''; ?>>Tên A-Z</option>
                    <option value="ten_za" <?php echo ($sort ?? '') === 'ten_za' ? 'selected' : ''; ?>>Tên Z-A</option>
                </select>
            </div>
        </form>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">STT</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($danh_sach)): ?>
                            <?php 
                            $stt = isset($page) ? ($page - 1) * 10 + 1 : 1; 
                            ?>
                            <?php foreach ($danh_sach as $user): ?>
                                <tr>
                                    <td><?php echo $stt++; ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($user['ten_tk'] ?? 'Chưa đặt tên'); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['so_dien_thoai'] ?: '---'); ?></td>
                                    <td><?php echo hien_thi_vai_tro_he_thong($user['vai_tro']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                data-user='<?php echo json_encode($user, JSON_HEX_APOS | JSON_HEX_QUOT); ?>' 
                                                onclick="mo_sua_user_modal(this)">
                                            <i class="fa fa-edit"></i> Sửa
                                        </button>
                                        <a href="admin.php?controller=user&action=delete&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')">
                                            <i class="fa fa-trash"></i> Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted p-3">Không tìm thấy tài khoản nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalThemUser" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="admin.php?controller=user&action=store">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Thêm tài khoản hệ thống</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php include __DIR__ . '/create.php'; ?>
        <div class="mb-3">
          <label class="form-label fw-bold">Mật khẩu khởi tạo *</label>
          <input type="password" name="mat_khau" class="form-control" required placeholder="Nhập mật khẩu">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalSuaUser" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="admin.php?controller=user&action=update">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Cập nhật thông tin tài khoản</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_user_id">
        <?php include __DIR__ . '/create.php'; ?>
        <div class="mb-3">
          <label class="form-label fw-bold">Mật khẩu mới (Để trống nếu giữ nguyên)</label>
          <input type="password" name="mat_khau" class="form-control" placeholder="Nhập mật khẩu mới nếu muốn đổi">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-success">Cập nhật</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function mo_sua_user_modal(element) {
    const user = JSON.parse(element.getAttribute('data-user'));
    document.getElementById('edit_user_id').value = user.id;
    
    document.querySelector('#modalSuaUser [name=ten_tk]').value = user.ten_tk || '';
    document.querySelector('#modalSuaUser [name=email]').value = user.email || '';
    document.querySelector('#modalSuaUser [name=so_dien_thoai]').value = user.so_dien_thoai || '';
    document.querySelector('#modalSuaUser [name=vai_tro]').value = user.vai_tro || 'nguoi_thue';
    document.querySelector('#modalSuaUser [name=mat_khau]').value = '';

    new bootstrap.Modal(document.getElementById('modalSuaUser')).show();
}
</script>
</body>
</html>