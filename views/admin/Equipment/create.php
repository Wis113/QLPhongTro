<div class="modal fade" id="modalThemThietBi" tabindex="-1" aria-labelledby="modalThemThietBiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalThemThietBiLabel">
                    <i class="fa fa-plus-circle text-primary me-2"></i>Thêm thiết bị mới 
                </h5>
                <button type="button" class="btn-close" data-bs-replace="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="admin.php?controller=equipment&action=store" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label for="ten_thiet_bi" class="form-label fw-bold text-secondary">Tên thiết bị <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="ten_thiet_bi" name="ten_thiet_bi" placeholder="VD: Giường gỗ, Tủ quần áo, Điều hòa..." required>
                    </div>

                    <div class="mb-3">
                        <label for="loai_thiet_bi" class="form-label fw-bold text-secondary">Loại thiết bị <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" id="loai_thiet_bi" name="loai_thiet_bi" required>
                            <option value="" selected disabled>-- Chọn loại --</option>
                            <option value="Nội thất">Nội thất</option>
                            <option value="Điện lạnh">Điện lạnh</option>
                            <option value="Điện tử">Điện tử</option>
                             <option value="Công nghệ">Công nghệ</option>
                                  <option value="Vệ sinh">Vệ sinh</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="hinh_anh" class="form-label fw-bold text-secondary">Hình ảnh thiết bị</label>
                        <input type="file" class="form-control form-control-sm" id="hinh_anh" name="hinh_anh" accept="image/*">
                        <div class="form-text text-muted">Hỗ trợ định dạng: jpg, jpeg, png.</div>
                    </div>

                    <div class="mb-3">
                        <label for="mo_ta" class="form-label fw-bold text-secondary">Mô tả thiết bị</label>
                        <textarea class="form-control form-control-sm" id="mo_ta" name="mo_ta" rows="3" placeholder="Nhập mô tả chi tiết về thông số, hãng sản xuất (nếu có)..."></textarea>
                    </div>

                </div>
                
                <div class="modal-footer bg-light rounded-bottom">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fa fa-save me-1"></i> Tạo mới
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>