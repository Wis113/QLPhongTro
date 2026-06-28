<?php
if (!$hd): ?>
  <div class="alert alert-danger text-center p-3">Lỗi cấu trúc: Không thể nạp biểu mẫu chỉnh sửa hoặc dữ liệu hợp đồng trống.</div>
<?php else: $r = $hd;
    $tv_ids_hien_tai = array_column($r['thanh_vien'] ?? [], 'nguoi_thue_id');
?>

<form action="admin.php?controller=contract&action=update" method="POST" class="p-2" id="formEditContract">
    <input type="hidden" name="id_hd" value="<?= (int)$r['id'] ?>">

    <div class="row g-3 small text-dark">

        <div class="col-md-6 mb-2">
            <label class="form-label fw-bold mb-1 text-secondary">Mã hợp đồng</label>
            <input type="text" class="form-control form-control-sm bg-light fw-bold text-primary" value="#<?= (int)($r['id'] ?? 0) ?>" readonly>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold mb-1">Phòng trọ áp dụng *</label>
            <select name="phong_id" class="form-select form-select-sm" required>
                <?php if (!empty($tat_ca_phong) && is_array($tat_ca_phong)): ?>
                    <?php foreach ($tat_ca_phong as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (int)$p['id'] === (int)$r['phong_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['ten_phong'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="<?= $r['phong_id'] ?>" selected>Giữ nguyên phòng hiện tại</option>
                <?php endif; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold mb-1">Giá thuê phòng / Tháng (VNĐ)</label>
            <input type="number" name="gia_thue" class="form-control form-control-sm text-end fw-bold text-danger" value="<?= (int)$r['gia_thue'] ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold mb-1">Tiền đặt cọc phòng (VNĐ)</label>
            <input type="number" name="tien_coc" class="form-control form-control-sm text-end fw-bold text-success" value="<?= (int)$r['tien_coc'] ?>">
        </div>

        <div class="col-md-12">
            <label class="form-label fw-bold mb-1 text-secondary">
                <i class="fa fa-users me-1"></i>Thành viên ở ghép (Bên C)
            </label>
            <select name="thanh_vien_ghep[]" id="edit_thanh_vien_ghep" 
                class="form-select form-select-sm" multiple="multiple"
                data-placeholder="-- Chọn thành viên ở ghép cùng phòng --">
                <?php if (!empty($danh_sach_user) && is_array($danh_sach_user)): ?>
                    <?php foreach ($danh_sach_user as $u): 
                        $uid = (int)($u['id'] ?? 0);
                        if ($uid === (int)$r['nguoi_thue_id']) continue;
                        $ho_ten   = htmlspecialchars(trim($u['ho_ten'] ?? ''), ENT_QUOTES, 'UTF-8');
                        $sdt      = htmlspecialchars(trim($u['so_dien_thoai'] ?? ''), ENT_QUOTES, 'UTF-8');
                        $label    = $ho_ten . ($sdt ? ' - ' . $sdt : '');
                        $selected = in_array($uid, $tv_ids_hien_tai) ? 'selected' : '';
                    ?>
                        <option value="<?= $uid ?>" <?= $selected ?>><?= $label ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <div id="edit_tb_so_luong" class="mt-1 fw-bold" style="font-size: 11px; color: #3498db;">
                Hiện có: <?= count($r['thanh_vien'] ?? []) ?> thành viên ở ghép
            </div>
        </div>

        <div class="col-md-12">
            <label class="form-label fw-bold mb-1">Điều khoản / Ghi chú bổ sung</label>
            <textarea name="dieu_khoan" class="form-control form-control-sm" rows="4"><?= htmlspecialchars($r['dieu_khoan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
        <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-sm btn-primary px-4 fw-bold">
            <i class="fa fa-save me-1"></i>Lưu thay đổi
        </button>
    </div>
</form>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
<script>
(function() {
    function khoiTaoSelect2Edit() {
        if (typeof $.fn.select2 === 'undefined') {
            setTimeout(khoiTaoSelect2Edit, 100);
            return;
        }
        
        var $select = $('#edit_thanh_vien_ghep');
        var $modal = $select.closest('.modal');

        $select.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $select.data('placeholder'),
            closeOnSelect: false,
            allowClear: true,
            dropdownParent: $modal.length ? $modal : $(document.body) 
        }).on('change', function() {
            var so_luong = $(this).val() ? $(this).val().length : 0;
            $('#edit_tb_so_luong').text('Hiện có: ' + so_luong + ' thành viên ở ghép');
        });
    }
    
    setTimeout(khoiTaoSelect2Edit, 150);
})();
</script>
<?php endif; ?>