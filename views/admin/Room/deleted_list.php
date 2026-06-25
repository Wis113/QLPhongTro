<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phòng - iROOM</title>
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
    </style>
</head>
<body>
      <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
<div class="container mt-4">
    <h2 class="mb-4">Danh sách phòng đã xóa (Thùng rác)</h2>
    
    <a href="admin.php?controller=room&action=index" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách phòng
    </a>

    <?php if (empty($deletedRooms)): ?>
        <div class="alert alert-info">Không có phòng nào trong thùng rác.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên phòng</th>
                    <th>Trạng thái cũ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deletedRooms as $room): ?>
                <tr>
                    <td><?= $room['id'] ?></td>
                    <td><?= htmlspecialchars($room['ten_phong']) ?></td>
               <td>
    <?= htmlspecialchars(
        $room['trang_thai'] == 'trong' ? 'Trống' : 
        ($room['trang_thai'] == 'da_thue' ? 'Đang thuê' : 
        ($room['trang_thai'] == 'bao_tri' ? 'Bảo trì' : $room['trang_thai']))
    ) ?>
</td>
                    <td>
                        <a href="admin.php?controller=room&action=restore&id=<?= $room['id'] ?>" 
                           class="btn btn-success btn-sm"
                           onclick="return confirm('Bạn có chắc muốn khôi phục phòng <?= htmlspecialchars($room['ten_phong']) ?> không?')">
                           <i class="fas fa-undo"></i> Khôi phục
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div></body>