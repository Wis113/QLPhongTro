<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="modal fade" id="modalSuaPhong" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            
            <form id="formSuaPhong" action="admin.php?controller=room&action=update" method="POST" enctype="multipart/form-data">
                
            <div class="modal-header bg-warning text-dark">
    <h5 class="modal-title fw-bold">
        <i class="bi bi-house-gear-fill me-2"></i> Cập nhật thông tin phòng
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
                
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_room_id" value="<?php echo intval($room['id'] ?? 0); ?>">

                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tên phòng</label>
                            <input type="text" name="ten_phong" class="form-control" value="<?php echo htmlspecialchars($room['ten_phong'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tầng</label>
                            <select name="tang" class="form-select" required>
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    $ten_tang = "Tầng " . $i;
                                    $selected = (isset($room['tang']) && ($room['tang'] == $ten_tang || $room['tang'] == $i || $room['tang'] == "Tầng ".$i)) ? 'selected' : '';
                                    echo "<option value='{$ten_tang}' {$selected}>{$ten_tang}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Giá thuê (VNĐ)</label>
                            <input type="text" 
                                   name="gia_thue" 
                                   id="edit_gia_thue" 
                                   class="form-control format-currency" 
                                   value="<?php echo number_format(intval($room['gia_thue'] ?? 0), 0, '', ','); ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Diện tích (m²)</label>
                            <input type="number" name="dien_tich" step="0.1" class="form-control" value="<?php echo floatval($room['dien_tich'] ?? 0); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Số người tối đa</label>
                            <input type="number" name="so_nguoi_toi_da" class="form-control" value="<?php echo intval($room['so_nguoi_toi_da'] ?? 1); ?>" required>
                        </div>
                        
                     <div class="col-md-4 mb-3">
    <label class="form-label fw-bold">Trạng thái phòng</label>
    <?php 
        $tt = mb_strtolower(trim($room['trang_thai'] ?? 'trong'), 'UTF-8');
        if ($tt == 'trong' || $tt == 'trống') {
            $lbl_status = 'TRỐNG (Sẵn sàng đón khách)';
            $class_status = 'text-success';
        } elseif ($tt == 'bảo trì' || $tt == 'bao tri') {
            $lbl_status = 'BẢO TRÌ (Đang sửa chữa)';
            $class_status = 'text-warning bg-dark';
        } else {
            $lbl_status = 'ĐANG THUÊ (Có hợp đồng)';
            $class_status = 'text-primary';
        }
    ?>
    <input type="text" class="form-control bg-light fw-bold <?php echo $class_status; ?>" 
           value="<?php echo $lbl_status; ?>" readonly>

    <input type="hidden" name="trang_thai" value="<?php echo htmlspecialchars($room['trang_thai'] ?? 'trong'); ?>">
</div>
                    
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Mô tả phòng</label>
                            <textarea name="mo_ta" class="form-control" rows="3"><?php echo htmlspecialchars($room['mo_ta'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Ảnh phòng (Có thể chọn nhiều ảnh mới để bổ sung)</label>
                            <input type="file" name="anh_phong[]" id="edit_anh_phong" class="form-control" multiple accept="image/*">
                            
                            <?php if (!empty($room['anh_phong']) && $room['anh_phong'] !== 'default.jpg'): ?>
                                <label class="form-label fw-bold d-block mt-3 mb-2 text-secondary" style="font-size: 0.9rem;">Ảnh hiện tại (Bấm X để xóa bớt):</label>
                                <div class="d-flex flex-wrap gap-3 align-items-center bg-light p-3 rounded border" id="container-anh-cu">
                                    <?php 
                                    $mang_anh = explode(',', $room['anh_phong']);
                                    foreach ($mang_anh as $ten_anh): 
                                        $ten_anh = trim($ten_anh);
                                        if (empty($ten_anh) || $ten_anh == 'default.jpg') continue;
                                   $url_anh = "/QLPHONGTRO/public/assets/images/" . $ten_anh;
                                    ?>
                                        <div class="position-relative khung-anh-cu" data-name="<?php echo htmlspecialchars($ten_anh); ?>" style="width: 100px; height: 100px;">
                                           <img src="<?php echo $url_anh; ?>" class="img-thumbnail w-100 h-100 object-fit-cover rounded" onerror="this.src='/QLPHONGTRO/img/default.jpg'">
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm p-0 d-flex align-items-center justify-content-center btn-xoa-anh-cu" 
                                                    onclick="removeOldImage(this)"
                                                    style="position: absolute; top: -5px; right: -5px; width: 22px; height: 22px; border-radius: 50%; font-size: 11px; font-weight: bold; line-height: 1; border: 1px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                                ✕
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div id="danh-sach-anh-xoa"></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-12 mt-4">
                            <label class="form-label fw-bold text-dark mb-1">Thiết bị trong phòng</label>
                            <p class="text-secondary mb-3" style="font-size: 0.85rem;">Chọn thiết bị có trong phòng. Có thể chỉnh số lượng và tình trạng cho từng thiết bị.</p>
                            
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3 mb-2">
                                <?php 
                                $ds_thiet_bi_he_thong = $tat_ca_thiet_bi ?? [];
                                $thiet_bi_da_co = $mapped_thiet_bi ?? [];

                                if (!empty($ds_thiet_bi_he_thong)):
                                    foreach ($ds_thiet_bi_he_thong as $tb):
                                        $id_tb = intval($tb['id']);
                                        $ten_tb = htmlspecialchars($tb['ten_thiet_bi']);
                                        
                                        $is_checked = isset($thiet_bi_da_co[$id_tb]);
                                        $sl_mac_dinh = $is_checked ? intval($thiet_bi_da_co[$id_tb]['so_luong']) : 1;
                                        $tt_mac_dinh = $is_checked ? htmlspecialchars($thiet_bi_da_co[$id_tb]['tinh_trang']) : 'Tốt';
                                ?>
                                    <div class="col">
                                        <div class="p-3 border rounded shadow-sm bg-white h-100 position-relative box-thiet-bi <?php echo $is_checked ? 'border-primary bg-light-subtle' : ''; ?>" style="transition: all 0.2s ease;">
                                            
                                            <div class="d-flex justify-content-center align-items-center mb-3">
                                                <div class="form-check text-center">
                                                    <input type="checkbox" 
                                                           name="thiet_bi[<?php echo $id_tb; ?>][selected]" 
                                                           class="form-check-input check-thiet-bi" 
                                                           id="chk_tb_<?php echo $id_tb; ?>" 
                                                           value="1" 
                                                           <?php echo $is_checked ? 'checked' : ''; ?>
                                                           style="cursor: pointer; transform: scale(1.2);">
                                                    <label class="form-check-label d-block fw-bold text-dark mt-1" for="chk_tb_<?php echo $id_tb; ?>" style="cursor: pointer; font-size: 0.95rem;">
                                                        <?php echo $ten_tb; ?>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="vung-cau-hinh-tb" style="<?php echo $is_checked ? '' : 'opacity: 0.5; pointer-events: none;'; ?>">
                                                <div class="mb-2">
                                                    <label class="small text-muted mb-1 d-block">Số lượng:</label>
                                                    <input type="number" 
                                                           name="thiet_bi[<?php echo $id_tb; ?>][so_luong]" 
                                                           class="form-control form-control-sm input-so-luong" 
                                                           value="<?php echo $sl_mac_dinh; ?>" 
                                                           min="1" 
                                                           required
                                                           <?php echo $is_checked ? '' : 'disabled'; ?>>
                                                </div>
                                                <div>
                                                    <label class="small text-muted mb-1 d-block">Tình trạng:</label>
                                                    <select name="thiet_bi[<?php echo $id_tb; ?>][tinh_trang]" class="form-select form-select-sm select-tinh-trang" <?php echo $is_checked ? '' : 'disabled'; ?>>
                                                        <option value="Tốt" <?php echo ($tt_mac_dinh === 'Tốt') ? 'selected' : ''; ?>>Tốt</option>
                                                        <option value="Cũ" <?php echo ($tt_mac_dinh === 'Cũ') ? 'selected' : ''; ?>>Cũ</option>
                                                        <option value="Hỏng" <?php echo ($tt_mac_dinh === 'Hỏng') ? 'selected' : ''; ?>>Hỏng</option>
                                                    </select>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                <?php 
                                    endforeach;
                                else:
                                    echo '<div class="col-12"><p class="text-danger italic">Chưa có danh mục thiết bị nào trong hệ thống!</p></div>';
                                endif; 
                                ?>
                            </div>
                        </div>

                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
const SO_ANH_TOI_DA = 4;

function removeOldImage(button) {
    if (confirm('Bạn có chắc chắn muốn xóa ảnh này không?')) {
        const itemAnh = button.closest('.khung-anh-cu');
        const tenAnh = itemAnh.getAttribute('data-name');
        
        const containerXoa = document.getElementById('danh-sach-anh-xoa');
        if (containerXoa) {
            const inputHidden = document.createElement('input');
            inputHidden.type = 'hidden';
            inputHidden.name = 'anh_xoa[]';
            inputHidden.value = tenAnh;
            containerXoa.appendChild(inputHidden);
        }
        
        itemAnh.remove();
        
        const containerAnh = document.getElementById('container-anh-cu');
        if (containerAnh && containerAnh.children.length === 0) {
            containerAnh.remove();
        }
    }
}

document.addEventListener('change', function(e) {
    if (e.target && e.target.classList.contains('form-control') && e.target.type === 'file') {
        if (e.target.id === 'edit_anh_phong') {
            const form = e.target.closest('form');
            const so_anh_cu_con_lai = form.querySelectorAll('.khung-anh-cu').length;
            const so_anh_moi_chon = e.target.files.length;

            if (so_anh_cu_con_lai + so_anh_moi_chon > SO_ANH_TOI_DA) {
                const so_luong_cho_phep = SO_ANH_TOI_DA - so_anh_cu_con_lai;
                alert(`Hệ thống giới hạn tối đa ${SO_ANH_TOI_DA} ảnh phòng!\nHiện tại bạn giữ lại ${so_anh_cu_con_lai} ảnh cũ, chỉ được chọn thêm tối đa ${so_luong_cho_phep} ảnh mới.`);
                e.target.value = ""; 
            }
        }
    }
});

document.addEventListener('change', function(e) {
    if (e.target && e.target.classList.contains('check-thiet-bi')) {
        const checkbox = e.target;
        const parentBox = checkbox.closest('.box-thiet-bi');
        const configZone = parentBox.querySelector('.vung-cau-hinh-tb');
        const fields = configZone.querySelectorAll('input, select');
        
        if (checkbox.checked) {
            parentBox.classList.add('border-primary', 'bg-light-subtle');
            configZone.style.opacity = "1";
            configZone.style.pointerEvents = "auto";
            fields.forEach(f => f.removeAttribute('disabled')); 
        } else {
            parentBox.classList.remove('border-primary', 'bg-light-subtle');
            configZone.style.opacity = "0.5";
            configZone.style.pointerEvents = "none";
            fields.forEach(f => f.setAttribute('disabled', 'true')); 
        }
    }
});

document.addEventListener('submit', function(e) {
    if (e.target && (e.target.id === 'formSuaPhong' || e.target.getAttribute('action').includes('action=update'))) {
        const form = e.target;
        
        const checkboxes = form.querySelectorAll('.check-thiet-bi');
        checkboxes.forEach(chk => {
            const parentBox = chk.closest('.box-thiet-bi');
            const fields = parentBox.querySelectorAll('.vung-cau-hinh-tb input, .vung-cau-hinh-tb select');
            if (chk.checked) {
                fields.forEach(f => f.removeAttribute('disabled'));
            } else {
                fields.forEach(f => f.setAttribute('disabled', 'true'));
            }
        });

        const inputGiaThue = form.querySelector('.format-currency');
        if (inputGiaThue) {
            inputGiaThue.value = inputGiaThue.value.replace(/,/g, '');
        }

        const so_anh_cu_con_lai = form.querySelectorAll('.khung-anh-cu').length;
        const fileInput = form.querySelector('input[type="file"]');
        const so_anh_moi_chon = fileInput ? fileInput.files.length : 0;

        if (so_anh_cu_con_lai + so_anh_moi_chon > SO_ANH_TOI_DA) {
            alert(`Lỗi: Tổng số ảnh phòng vượt quá giới hạn ${SO_ANH_TOI_DA} hình. Vui lòng kiểm tra lại!`);
            e.preventDefault();
            return false;
        }

        console.log("Form đang được gửi đi hợp lệ!");
    }
});
</script>