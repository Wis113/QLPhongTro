
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<div class="modal fade" id="modalThemPhong" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
<div class="modal-header bg-primary text-white">
    <h5 class="modal-title fw-bold">
        <i class="bi bi-plus-circle-fill me-2"></i> Thêm phòng mới
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
                <div class="modal-body">
                   <form id="formThemPhong" action="admin.php?controller=room&action=store" method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Số phòng *</label>
                                <input type="text" name="ten_phong" class="form-control" placeholder="Ví dụ: PHONGC101" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tầng *</label>
                                <select class="form-select" name="tang">
                                    <option value="Tầng 1">Tầng 1</option>
                                    <option value="Tầng 2">Tầng 2</option>
                                    <option value="Tầng 3">Tầng 3</option>
                                    <option value="Tầng 4">Tầng 4</option>
                                    <option value="Tầng 5">Tầng 5</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Giá phòng/tháng (VNĐ) *</label>
                                <input type="text" name="gia_thue" class="form-control format-currency" placeholder="Nhập giá phòng" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Diện tích (m²) *</label>
                                <input type="number" name="dien_tich" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số người tối đa</label>
                                <input type="number" name="so_nguoi_toi_da" class="form-control" value="1">
                            </div>
                          
                        <input type="hidden" name="trang_thai" value="trong">
                            <div class="col-12">
                                <label class="form-label fw-bold">Mô tả</label>
                                <textarea class="form-control" name="mo_ta" rows="4" placeholder="Nhập mô tả phòng..."></textarea>
                            </div>
                         <div class="col-12">
    <label class="form-label fw-bold">Ảnh phòng (Tối đa 4 ảnh)</label>
    <input type="file" id="tai_anh_phong" name="anh_phong[]" class="form-control" multiple accept="image/*">
    <div id="bao_loi_anh" class="text-danger small mt-1"></div>
</div>
<div class="col-12 mt-4">
    <label class="form-label fw-bold d-block text-dark">Thiết bị trong phòng</label>
    <p class="text-secondary mb-3" style="font-size: 0.85rem;">Chọn thiết bị có trong phòng. Có thể chỉnh số lượng và tình trạng cho từng thiết bị.</p>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mb-2">
        <?php
        $danh_sach_tb_hien_thi = $danh_sach_tb ?? [];
        $tb_da_co = $thiet_bi_cua_phong ?? []; 

        // 2. VÒNG LẶP DỮ LIỆU ĐỘNG
        if (!empty($danh_sach_tb_hien_thi)):
            foreach ($danh_sach_tb_hien_thi as $tb):
                $id_tb = intval($tb['id']);
                $name = htmlspecialchars($tb['ten_thiet_bi']);

                $is_checked = isset($tb_da_co[$id_tb]) ? 'checked' : '';
                $sl_default = isset($tb_da_co[$id_tb]) ? intval($tb_da_co[$id_tb]['so_luong']) : 1;
                $tt_default = isset($tb_da_co[$id_tb]) ? $tb_da_co[$id_tb]['tinh_trang'] : 'Tốt';
                
                $hide_class = $is_checked ? '' : 'd-none';
                $disabled_attr = $is_checked ? '' : 'disabled';
                $border_class = $is_checked ? 'border-primary' : '';
        ?>
        <div class="col">
            <div class="card h-100 border rounded p-3 text-center card-thiet-bi shadow-sm <?php echo $border_class; ?>" 
                 id="box_tb_<?php echo $id_tb; ?>" 
                 style="cursor: pointer; border-width: 2px !important; transition: all 0.2s;">
                
                <div class="form-check d-flex justify-content-center align-items-center mb-2">
                    <input class="form-check-input input-check-tb" type="checkbox" 
                           name="thiet_bi[<?php echo $id_tb; ?>][chon]" 
                           value="1" 
                           id="chk_tb_<?php echo $id_tb; ?>" 
                           style="width: 20px; height: 20px;"
                           <?php echo $is_checked; ?>>
                    <label class="form-check-label fw-bold ms-2 mb-0 text-dark" for="chk_tb_<?php echo $id_tb; ?>" style="cursor: pointer;">
                        <?php echo $name; ?>
                    </label>
                </div>
                
                <div class="khu-vuc-cau-hinh mt-2 pt-2 border-top text-start <?php echo $hide_class; ?>" 
                     id="config_box_<?php echo $id_tb; ?>">
                    
                    <div class="mb-2">
                        <label class="form-label mb-1 text-secondary" style="font-size: 0.8rem;">Số lượng:</label>
                        <input type="number" name="thiet_bi[<?php echo $id_tb; ?>][so_luong]" 
                               class="form-control form-control-sm" 
                               value="<?php echo $sl_default; ?>" min="1" <?php echo $disabled_attr; ?>>
                    </div>
                    <div>
                        <label class="form-label mb-1 text-secondary" style="font-size: 0.8rem;">Tình trạng:</label>
                        <select name="thiet_bi[<?php echo $id_tb; ?>][tinh_trang]" 
                                class="form-select form-select-sm" <?php echo $disabled_attr; ?>>
                            <option value="Tốt" <?php echo $tt_default == 'Tốt' ? 'selected' : ''; ?>>Tốt</option>
                            <option value="Mới" <?php echo $tt_default == 'Mới' ? 'selected' : ''; ?>>Mới</option>
                            <option value="Cũ" <?php echo $tt_default == 'Cũ' ? 'selected' : ''; ?>>Cũ</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            endforeach;
        else:
            echo '<div class="col-12"><p class="text-danger text-center">Chưa có danh mục thiết bị nào trong hệ thống!</p></div>';
        endif; 
        ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll('.input-check-tb');
    
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            const card = this.closest('.card-thiet-bi');
            const configBox = card.querySelector('.khu-vuc-cau-hinh');
            const inputs = configBox.querySelectorAll('input, select');

            if (this.checked) {
                configBox.classList.remove('d-none');
                card.classList.add('border-primary');
                inputs.forEach(input => input.removeAttribute('disabled'));
            } else {
                configBox.classList.add('d-none');
                card.classList.remove('border-primary');
                inputs.forEach(input => input.setAttribute('disabled', 'true'));
            }
        });
    });

    const cards = document.querySelectorAll('.card-thiet-bi');
    cards.forEach(function (card) {
        card.addEventListener('click', function (e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT' || e.target.tagName === 'LABEL' || e.target.tagName === 'OPTION') {
                return;
            }
            const checkbox = this.querySelector('.input-check-tb');
            checkbox.checked = !checkbox.checked;
            checkbox.dispatchEvent(new Event('change'));
        });
    });
});
</script>

<script>
document.getElementById('tai_anh_phong').addEventListener('change', function() {
    const SO_ANH_TOI_DA = 4;
    const input = this;
    const errorDiv = document.getElementById('bao_loi_anh');
    
    if (input.files.length > SO_ANH_TOI_DA) {
        errorDiv.innerText = `Lỗi: Ông chỉ được phép chọn tối đa ${SO_ANH_TOI_DA} ảnh cho mỗi phòng!`;
        input.value = ''; 
    } else {
        errorDiv.innerText = ''; 
    }
});
</script>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" form="formThemPhong" class="btn btn-primary">Tạo mới</button>
                </div>
            </div>
        </div>
    </div>