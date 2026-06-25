<?php
if (!empty($equipment)): 
?>
<div class="modal fade" id="modalSuaThietBi" tabindex="-1" aria-labelledby="modalSuaThietBiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-white border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="modalSuaThietBiLabel">Sửa thiết bị</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="admin.php?controller=equipment&action=update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $equipment['id']; ?>">

                <div class="modal-body py-3 text-start">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên thiết bị *</label>
                        <input type="text" class="form-control form-control-sm text-dark" name="ten_thiet_bi" 
                               value="<?php echo htmlspecialchars($equipment['ten_thiet_bi']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Loại thiết bị</label>
                        <select class="form-select form-select-sm text-dark" name="loai_thiet_bi">
                            <option value="Nội thất" <?php echo ($equipment['loai_thiet_bi'] == 'Nội thất') ? 'selected' : ''; ?>>Nội thất</option>
                            <option value="Điện lạnh" <?php echo ($equipment['loai_thiet_bi'] == 'Điện lạnh') ? 'selected' : ''; ?>>Điện lạnh</option>
                            <option value="Điện tử" <?php echo ($equipment['loai_thiet_bi'] == 'Điện tử') ? 'selected' : ''; ?>>Điện tử</option>
                            <option value="Công nghệ" <?php echo ($equipment['loai_thiet_bi'] == 'Công nghệ') ? 'selected' : ''; ?>>Công nghệ</option>
                               <option value="Vệ sinh" <?php echo ($equipment['loai_thiet_bi'] == 'Vệ sinh') ? 'selected' : ''; ?>>Vệ sinh</option>
                            
                            
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả</label>
                        <textarea class="form-control form-control-sm text-dark" name="mo_ta" rows="3"><?php echo htmlspecialchars($equipment['mo_ta']); ?></textarea>
                    </div>

                  <div class="mb-3">
    <label class="form-label text-secondary small fw-bold">Hình ảnh thiết bị</label>
    <div class="d-flex align-items-center gap-3 mb-2 bg-light p-2 rounded-3 border border-dashed">
        <?php 
            $ten_anh_cu = !empty($equipment['hinh_anh']) ? htmlspecialchars($equipment['hinh_anh']) : 'default.jpg';
            $url_anh_cu = 'public/assets/images/' . $ten_anh_cu;
        ?>
        <img src="<?php echo $url_anh_cu; ?>" 
             alt="Ảnh cũ" class="rounded border shadow-sm" style="width: 55px; height: 55px; object-fit: cover;"
             id="preview-img-edit" onerror="this.onerror=null; this.src='public/assets/images/default.jpg';">
        <div>
            <span class="d-block text-muted small" style="font-size: 11px;">Ảnh hiện tại</span>
            <span class="text-truncate d-inline-block text-secondary fs-7" style="max-width: 220px;">
                <?php echo !empty($equipment['hinh_anh']) ? htmlspecialchars($equipment['hinh_anh']) : 'Chưa có ảnh'; ?>
            </span>
        </div>
    </div>
    <input type="file" class="form-control form-control-sm" name="hinh_anh" id="file-upload-edit" accept="image/*">
</div>
                </div>

                <div class="modal-footer border-top-0 pt-0 justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal" style="background-color: #6c757d; border: none;">Hủy</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3" style="background-color: #007bff; border: none;">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).off('change', '#file-upload-edit').on('change', '#file-upload-edit', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            $('#preview-img-edit').attr('src', event.target.result);
        }
        reader.readAsDataURL(file);
    }
});
</script>
<?php 
endif; 
?>