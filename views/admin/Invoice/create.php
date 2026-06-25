<div class="modal fade" id="modalTinhTien" tabindex="-1" role="dialog" aria-labelledby="modalTinhTienLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTinhTienLabel"><i class="fa fa-calculator me-2"></i> TÍNH TIỀN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formTinhTien" action="admin.php?controller=invoice&action=generateAll" method="POST">

                    <div class="mb-3">
                        <label class="fw-bold mb-2"><span class="text-danger">*</span> Ngày lập hóa đơn:</label>
                        <input type="date" id="ngay_lap" name="ngay_lap" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2"><span class="text-danger">*</span> Hạn thanh toán:</label>
                        <input type="date" id="han_thanh_toan" name="han_thanh_toan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2"><span class="text-danger">*</span> Phòng:</label>
                        <select name="phong_id" class="form-select" required>
                            <option value="all">Tất cả</option>

                            <?php if (!empty($phong_co_hop_dong)): ?>
                                <?php foreach ($phong_co_hop_dong as $p): ?>
                                    <option value="<?= htmlspecialchars($p['id']) ?>">
                                        <?= htmlspecialchars($p['ten_phong']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>Chưa có phòng nào hoạt động</option>
                            <?php endif; ?>

                        </select>
                    </div>

                </form>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal"><i class="fa fa-times me-1"></i> Đóng</button>
                <button type="submit" form="formTinhTien" class="btn btn-primary px-3"><i class="fa fa-calculator me-1"></i> Tính tiền</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ngayLapInput = document.getElementById('ngay_lap');
        const hanThanhToanInput = document.getElementById('han_thanh_toan');
        let isManualChange = false; 

        function updateDueDate() {
            if (isManualChange) return; 

            let date = new Date(ngayLapInput.value);
            date.setDate(date.getDate() + 7);
            hanThanhToanInput.value = date.toISOString().split('T')[0];
        }

        hanThanhToanInput.addEventListener('change', function() {
            isManualChange = true; 
        });

        ngayLapInput.addEventListener('change', function() {
            updateDueDate();
        });
        updateDueDate();
    });
</script>
