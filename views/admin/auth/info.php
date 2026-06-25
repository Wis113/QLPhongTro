<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="modalNhapThongTinDau" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg text-start" style="color: #333;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold"><i class="fa fa-id-card me-2"></i> KÍCH HOẠT HỒ SƠ THÀNH VIÊN</h5>
      </div>
      <form id="formCapNhatHoSoDau" onsubmit="gui_ho_so_lan_dau(event)">
        <div class="modal-body p-4" style="font-size: 14px;">
          <div class="alert alert-warning mb-3">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <strong>Chào mừng bạn!</strong> Đây là lần đầu tiên bạn đăng nhập hệ thống iROOM. Vui lòng hoàn thành hồ sơ bắt buộc dưới đây để kích hoạt tài khoản sử dụng phòng.
          </div>
          
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
              <input type="text" name="ho_ten" class="form-control" required placeholder="Nhập đầy đủ họ và tên giống trên CCCD">
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
              <input type="tel" name="so_dien_thoai" class="form-control" pattern="[0-9]{9,11}" required placeholder="Ví dụ: 0912345678">
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-bold">Số CCCD / CMND <span class="text-danger">*</span></label>
              <input type="text" name="cccd" class="form-control" required placeholder="Nhập chuẩn 12 số định danh">
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-bold">Ngày sinh <span class="text-danger">*</span></label>
              <input type="date" name="ngay_sinh" class="form-control" required>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-bold">Giới tính <span class="text-danger">*</span></label>
              <select name="gioi_tinh" class="form-select" required>
                <option value="">-- Chọn giới tính --</option>
                <option value="Nam">Nam</option>
                <option value="Nu">Nữ</option>
              </select>
            </div>

            <div class="col-md-12">
              <label class="form-label fw-bold">Địa chỉ thường trú (Quê quán) <span class="text-danger">*</span></label>
              <textarea name="dia_chi" class="form-control" rows="2" required placeholder="Ghi rõ địa chỉ thường trú ghi trên CCCD"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="submit" class="btn btn-success px-4 fw-bold">Hoàn tất & Đăng nhập hệ thống</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let modalKhaiBao;

function Mở_Modal_Nhap_Thong_Tin_Bat_Buoc() {
    modalKhaiBao = new bootstrap.Modal(document.getElementById('modalNhapThongTinDau'));
    modalKhaiBao.show();
}

function gui_ho_so_lan_dau(event) {
    event.preventDefault();
    
    const formData = new FormData(document.getElementById('formCapNhatHoSoDau'));
    const du_lieu = Object.fromEntries(formData.entries());

    gui_json('admin.php?controller=tenant&action=store_initial', du_lieu)
        .then(r => {
            alert(r.message);
            window.location.href = 'admin.php?controller=home&action=index';
        })
        .catch(e => {
            alert('Lỗi: ' + e.message);
        });
}

// Kiểm tra xem có bị điều hướng ngược ra ngoài bắt khai báo hay không
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('yeu_cau_khai_bao') === '1') {
        Mở_Modal_Nhap_Thong_Tin_Bat_Buoc();
    }
});
</script>