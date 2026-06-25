<?php
if (!function_exists('h')) {
    function h($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
}
$tk = $thong_ke;
$stats = [
    ['label' => 'Tổng người thuê', 'value' => $tk['tong'] ?? 0, 'icon' => 'fa-users', 'color' => '#3498db'],
    ['label' => 'Đang thuê phòng', 'value' => $tk['dang_thue_phong'] ?? 0, 'icon' => 'fa-door-open', 'color' => '#2ecc71'],
    ['label' => 'Khách thuê Nam', 'value' => $tk['nam'] ?? 0, 'icon' => 'fa-mars', 'color' => '#9b59b6'],
    ['label' => 'Khách thuê Nữ', 'value' => $tk['nu'] ?? 0, 'icon' => 'fa-venus', 'color' => '#e91e63'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($page_title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body { background-color: #f4f7f6; font-size: 14px; margin: 0; padding: 0; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; top: 0; left: 0; color: white; z-index: 1000; overflow-y: auto; }
        .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; display: block; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #3498db; color: white; }
        .main-content { margin-left: 240px; padding: 20px; min-height: 100vh; width: calc(100% - 240px); }
        .stat-card { border-radius: 12px; padding: 18px 20px; color: #fff; display: flex; align-items: center; gap: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .stat-icon { width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    </style>
</head>
<body>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>

    <div>
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h4 class="fw-bold text-dark"><i class="fa fa-users text-primary me-2"></i>Quản lý thông tin khách thuê phòng</h4>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalThem">
                <i class="fa fa-user-plus me-1"></i> Thêm khách thuê mới
            </button>
        </div>

        <div class="row g-3 mb-4">
            <?php foreach ($stats as $s): ?>
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="background: <?= $s['color']; ?>">
                    <div class="stat-icon"><i class="fa <?= $s['icon']; ?>"></i></div>
                    <div>
                        <small class="opacity-75 d-block text-uppercase fw-semibold" style="font-size:11px;"><?= $s['label']; ?></small>
                        <h3 class="mb-0 fw-bold"><?= $s['value']; ?></h3>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="admin.php" class="row g-2">
                    <input type="hidden" name="controller" value="tenant">
                    
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm tên, SĐT, số CCCD... " value="<?= h($search) ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <select name="gioi_tinh" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Tất cả giới tính --</option>
                            <option value="Nam" <?= $gioi_tinh === 'Nam' ? 'selected' : '' ?>>Nam</option>
                            <option value="Nu" <?= $gioi_tinh === 'Nu' ? 'selected' : '' ?>>Nữ</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <select name="sap_xep" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="id_desc" <?= $sort === 'id_desc' ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>Cũ nhất </option>
                            <option value="ten_asc" <?= $sort === 'ten_asc' ? 'selected' : '' ?>>Tên từ A -> Z</option>
                            <option value="ten_desc" <?= $sort === 'ten_desc' ? 'selected' : '' ?>>Tên từ Z -> A</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center small">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th>STT</th>
                                <th class="text-start">Họ và tên</th>
                                <th>Số điện thoại</th>
                                <th>Số CCCD</th>
                                <th>Giới tính</th>
                                <th>Ngày vào</th>
                                <!-- <th>Liên kết TK</th> -->
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($danh_sach)): ?>
                                <tr><td colspan="8" class="text-muted py-4">Không tìm thấy thông tin khách thuê nào phù hợp.</td></tr>
                            <?php else: ?>
                                <?php 
                                $page = max(1, (int)($_GET['page'] ?? 1));
                                $stt = ($page - 1) * 10 + 1; // Giả định hiển thị 10 dòng/trang giống file Model của bạn
                                ?>
                                <?php foreach ($danh_sach as $nt): ?>
                                <tr>
                                    <td class="text-muted fw-bold"><?= $stt++ ?></td>
                                    <td class="text-start fw-bold text-dark"><?= h($nt['ho_ten']) ?></td>
                                    <td><?= h($nt['so_dien_thoai'] ?: '—') ?></td>
                                    <td><?= h($nt['cccd'] ?: '—') ?></td>
                                    
                                    <td><?php $gt = strtolower(trim($nt['gioi_tinh'] ?? ''));
                                        if ($gt === 'nam') {
                                            echo 'Nam';
                                        } elseif ($gt === 'nu' || $gt === 'nữ') {
                                            echo 'Nữ';
                                        } else {
                                            echo '—';}?>
                                    </td>

                                    <td><?= $nt['ngay_vao'] ? date('d/m/Y', strtotime($nt['ngay_vao'])) : '—' ?></td>
                                    <!-- <td><?= $nt['tai_khoan_id'] ? '<span class="text-success"><i class="fa fa-check-circle me-1"></i>Đã nối</span>' : '<span class="text-muted"><i class="fa fa-times-circle me-1"></i>Chưa</span>' ?></td> -->
                                    <td>
                                        <button class="btn btn-info btn-xs text-white px-2 py-1" onclick="mo_chi_tiet(<?= $nt['id'] ?>, '<?= addslashes($nt['ho_ten']) ?>')"><i class="fa fa-eye"></i></button>
                                        <button class="btn btn-warning btn-xs text-white px-2 py-1" onclick="mo_sua(<?= $nt['id'] ?>)"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger btn-xs px-2 py-1" onclick="xac_nhan_xoa(<?= $nt['id'] ?>, '<?= addslashes($nt['ho_ten']) ?>')"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php if ($tong_so_trang > 1): ?>
            <div class="card-footer bg-transparent border-0 pt-3">
                <nav>
                    <ul class="pagination pagination-sm justify-content-center mb-0">
                        <?php for ($i = 1; $i <= $tong_so_trang; $i++): ?>
                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                <a class="page-link" href="admin.php?controller=tenant&page=<?= $i ?>&search=<?= urlencode($search) ?>&gioi_tinh=<?= $gioi_tinh ?>&sap_xep=<?= $sort ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="modalThem" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalThemLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <form class="modal-content border-0 shadow-lg" method="POST" action="admin.php?controller=tenant&action=store">
          <div class="modal-header bg-primary text-white p-3">
            <h5 class="modal-title small fw-bold text-uppercase" id="modalThemLabel">
                <i class="fa fa-user-plus me-2"></i>Thêm khách thuê mới
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4 row g-3 small">
              <div class="col-md-12">
                <label class="form-label fw-bold text-secondary">Họ và tên <span class="text-danger">*</span></label>
                <input type="text" name="ho_ten" class="form-control form-control-sm" placeholder="Nhập họ và tên..." required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Số điện thoại</label>
                <input type="tel" name="so_dien_thoai" class="form-control form-control-sm" placeholder="Ví dụ: 0912345678">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Số CCCD / CMND</label>
                <input type="text" name="cccd" class="form-control form-control-sm" placeholder="Nhập số căn cước công dân...">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control form-control-sm">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Giới tính</label>
                <select name="gioi_tinh" class="form-select form-select-sm">
                  <option value="">-- Chọn giới tính --</option>
                  <option value="Nam">Nam</option>
                  <option value="Nu">Nữ</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Liên kết tài khoản hệ thống</label>
                <select name="tai_khoan_id" class="form-select form-select-sm">
                  <option value="">-- Không liên kết / Tạo tự do --</option>
                  <?php if (!empty($ds_tai_khoan)): ?>
                      <?php foreach ($ds_tai_khoan as $tk_item): ?>
                        <option value="<?= (int)$tk_item['id'] ?>">
                            <?= htmlspecialchars($tk_item['ten_tk'] ?? '', ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($tk_item['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
                        </option>
                      <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold text-secondary">Ngày vào ở</label>
                <input type="date" name="ngay_vao" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
              </div>

              <div class="col-md-12">
                <label class="form-label fw-bold text-secondary">Địa chỉ thường trú</label>
                <textarea name="dia_chi" class="form-control form-control-sm" rows="3" placeholder="Số nhà, đường phố, thôn/xóm, quận/huyện..."></textarea>
              </div>
          </div>
          <div class="modal-footer bg-light p-2 pe-3">
            <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Hủy bỏ</button>
            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="fa fa-save me-1"></i> Lưu lại</button>
          </div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="modalChiTiet" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-info text-white p-3">
            <h5 class="modal-title small fw-bold text-uppercase" id="tieuDeChiTiet">Chi tiết hồ sơ</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-0" id="noiDungChiTiet"></div>
          <div class="modal-footer bg-light p-2">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modalSua" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form class="modal-content" method="POST" action="admin.php?controller=tenant&action=update">
          <div class="modal-header bg-warning text-white p-3">
            <h5 class="modal-title small fw-bold text-uppercase"><i class="fa fa-user-edit me-2"></i>Cập nhật thông tin khách thuê</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" id="noidung_sua"></div>
          <div class="modal-footer bg-light p-2">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Thoát</button>
            <button type="submit" class="btn btn-warning btn-sm text-white"><i class="fa fa-check me-1"></i> Lưu thay đổi</button>
          </div>
        </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function mo_chi_tiet(id, ten) {
        document.getElementById('tieuDeChiTiet').innerHTML = '<i class="fa fa-user me-2"></i>Hồ sơ: ' + ten;
        document.getElementById('noiDungChiTiet').innerHTML = '<div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x text-info"></i></div>';
        new bootstrap.Modal(document.getElementById('modalChiTiet')).show();
        fetch('admin.php?controller=tenant&action=detail&id=' + id)
            .then(r => r.text())
            .then(html => document.getElementById('noiDungChiTiet').innerHTML = html);
    }

    function mo_sua(id) {
        document.getElementById('noidung_sua').innerHTML = '<div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x text-warning"></i></div>';
        new bootstrap.Modal(document.getElementById('modalSua')).show();
        fetch('admin.php?controller=tenant&action=edit&id=' + id)
            .then(r => r.text())
            .then(html => document.getElementById('noidung_sua').innerHTML = html);
    }

    function xac_nhan_xoa(id, ten) {
        Swal.fire({
            title: 'Xóa hồ sơ khách thuê?',
            text: 'Bạn có chắc chắn muốn xóa hồ sơ của khách "' + ten + '"? Hành động này không thể hoàn tác.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#95a5a6',
            confirmButtonText: 'Đồng ý xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'admin.php?controller=tenant&action=delete&id=' + id;
            }
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    const thongBao = urlParams.get('thong_bao');
    if (thongBao === 'added') Swal.fire('Thành công!', 'Đã thêm mới lý lịch khách thuê!', 'success');
    if (thongBao === 'updated') Swal.fire('Đã cập nhật!', 'Thông tin khách thuê đã lưu thay đổi!', 'success');
    if (thongBao === 'deleted') Swal.fire('Đã xóa!', 'Hồ sơ người thuê đã được gỡ bỏ khỏi hệ thống!', 'success');
    if (thongBao === 'error') Swal.fire('Thất bại', 'Có lỗi nghiệp vụ hoặc dữ liệu bị trùng lặp xảy ra.', 'error');
    </script>
</body>
</html>