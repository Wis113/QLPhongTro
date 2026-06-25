<div class="modal fade" id="editSuCoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="admin.php?controller=incident&action=update" method="POST" class="modal-content" id="editSuCoForm">
    
   <div class="modal-header" style="background-color: #ffc107;">
    <h5 class="modal-title">
        <i class="fas fa-exclamation-triangle me-2"></i> Cập nhật sự cố
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
            <div class="modal-body">
                <input type="hidden" name="id" id="suco_id">
                
                <div class="mb-3">
                    <label>Trạng thái</label>
          <select name="trang_thai" class="form-select" id="trang_thai">
    <option value="cho_xu_ly">Chờ xử lý</option>
    <option value="dang_xu_ly">Đang xử lý</option>
    <option value="da_xu_ly">Đã xong</option>
    <option value="da_huy">Đã hủy</option>
</select>
                </div>

                <div class="mb-3">
                    <label>Mức độ ưu tiên</label>
             <select name="muc_do" class="form-select" id="muc_do">
    <option value="khan_cap">Khẩn cấp</option>
    <option value="cao">Cao</option>
    <option value="trung_binh">Trung bình</option>
    <option value="thap">Thấp</option>
</select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Chi phí (VNĐ)</label>
                        <input type="number" name="chi_phi" class="form-control" id="chi_phi">
                    </div>
                   <div class="col-md-6 mb-3">
    <label>Bên chịu phí</label>
<select name="ben_chi_phi" class="form-select" id="ben_chi_phi">
    <option value="">-- Chưa xác định --</option> 
    <option value="chu_tro">Chủ nhà</option> <option value="nguoi_thue">Người thuê</option>
</select>
</div>
                </div>
<div class="mb-3">
    <label class="form-label">Mô tả sự cố/chi phí:</label>
    <textarea class="form-control" name="mo_ta" id="mo_ta" placeholder="Ví dụ: Thay bóng đèn hành lang"></textarea>
</div>
               
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSuCo(id, trangThai, mucDo, chiPhi, benChiPhi, ghiChu) {
    $('#suco_id').val(id);
    $('#trang_thai').val(trangThai.trim());
    $('#muc_do').val(mucDo.trim());
    $('#chi_phi').val(chiPhi);


    $('#ben_chi_phi').val(benChiPhi.trim());
$('#mo_ta').val(ghiChu);
    var myModal = new bootstrap.Modal(document.getElementById('editSuCoModal'));
    myModal.show();
}

</script>
<script>
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    if (msg === 'success') {
        Swal.fire({
            icon: 'success',
            title: 'Thành công!',
            text: 'Cập nhật sự cố thành công!', 
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
$('#editSuCoForm').on('submit', function(e) {
    let status = $('#trang_thai').val(); 
    let chiPhi = parseFloat($('#chi_phi').val()) || 0; 
    let benChiuPhi = $('#ben_chi_phi').val();
    let moTa = $('#mo_ta').val().trim();

    if (status === 'da_xu_ly') {
        
        let isChuNha = (benChiuPhi === 'chu_tro');
        
        // Kiểm tra lỗi
        let loiChuaDuThongTin = false;
        
        if (chiPhi <= 0 || benChiuPhi === "") {
            loiChuaDuThongTin = true;
        } else if (!isChuNha && moTa === "") { 
            // Chỉ chặn nếu không phải chủ nhà mà lại để trống mô tả
            loiChuaDuThongTin = true;
        }

        if (loiChuaDuThongTin) {
            e.preventDefault(); 
            Swal.fire({
                icon: 'error',
                title: 'Chưa đủ thông tin!',
                text: 'Vui lòng nhập Chi phí và chọn Bên chịu phí. ' + (!isChuNha ? 'Ngoài ra, bạn cần nhập Mô tả sự cố.' : ''),
            });
        }
    }
});

</script>