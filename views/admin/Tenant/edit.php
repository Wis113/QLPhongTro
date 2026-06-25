<?php
if (!function_exists('h')) {
    function h($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
}

if (!$nt): ?>
  <div class="alert alert-danger text-center small">Không thể lấy dữ liệu để chỉnh sửa.</div>
<?php else: ?>
<input type="hidden" name="id_nt" value="<?= (int)$nt['id'] ?>">
<div class="row g-3 small">
  <div class="col-md-12">
    <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
    <input type="text" name="ho_ten" class="form-control form-control-sm" value="<?= h($nt['ho_ten']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Số điện thoại</label>
    <input type="tel" name="so_dien_thoai" class="form-control form-control-sm" value="<?= h($nt['so_dien_thoai']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Số CCCD / CMND</label>
    <input type="text" name="cccd" class="form-control form-control-sm" value="<?= h($nt['cccd']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Ngày sinh</label>
    <input type="date" name="ngay_sinh" class="form-control form-control-sm" value="<?= h($nt['ngay_sinh']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Giới tính</label>
    <select name="gioi_tinh" class="form-select form-select-sm">
      <option value="">-- Chọn giới tính --</option>
      <option value="Nam" <?= $nt['gioi_tinh'] === 'Nam' ? 'selected' : '' ?>>Nam</option>
      <option value="Nu" <?= $nt['gioi_tinh'] === 'Nu' ? 'selected' : '' ?>>Nữ</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Tài khoản liên kết hệ thống</label>
    <select name="tai_khoan_id" class="form-select form-select-sm">
      <option value="">-- Gỡ bỏ liên kết --</option>
      <?php if($nt['tai_khoan_id']): ?>
        <option value="<?= $nt['tai_khoan_id'] ?>" selected><?= h($nt['ten_tk']) ?> (Tài khoản hiện tại)</option>
      <?php endif; ?>
      <?php foreach ($ds_tai_khoan as $tk): ?>
        <option value="<?= $tk['id'] ?>"><?= h($tk['ten_tk']) ?> (<?= h($tk['email']) ?>)</option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label fw-bold">Ngày dọn vào ở</label>
    <input type="date" name="ngay_vao" class="form-control form-control-sm" value="<?= h($nt['ngay_vao']) ?>">
  </div>
  <div class="col-md-12">
    <label class="form-label fw-bold">Địa chỉ thường trú</label>
    <textarea name="dia_chi" class="form-control form-control-sm" rows="2"><?= h($nt['dia_chi']) ?></textarea>
  </div>
</div>
<?php endif; ?>