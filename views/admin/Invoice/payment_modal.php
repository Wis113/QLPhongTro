<style>

    /* Làm mờ ô readonly */
input[readonly] {
    background-color: #e9ecef !important;
    cursor: not-allowed;
    border-color: #ced4da;
    color: #495057;
}

/* Kiểu cho khung preview ảnh */
#image-preview-wrapper {
    padding: 10px;
    border: 1px dashed #adb5bd;
    background: #f8f9fa;
    margin-top: 10px;
}
    </style>

<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
         <div class="modal-header bg-light">
    <h5 class="modal-title fw-bold text-success">
        <i class="fa fa-money-bill-wave me-2"></i> Xác nhận thanh toán
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
       
   <form action="admin.php?controller=invoice&action=savePayment" method="POST" 
      enctype="multipart/form-data" 
      onsubmit="return checkPaymentLimit()">
                <div id="payment-error-box" class="alert alert-danger" style="display: none;"></div>
            <div class="modal-body">
                    <input type="hidden" name="hoa_don_id" id="modal_hoa_don_id">
                    <h6 class="fw-bold text-secondary mb-2">
        <i class="fa fa-info-circle me-1"></i> Thông tin hóa đơn
    </h6>
                 <div class="p-3 mb-3 border rounded bg-light">
    <div class="row">
        <div class="col-6">
            <p class="mb-1 text-muted small">Mã hóa đơn:</p>
            <strong id="modal_ma_hd" class="d-block mb-2"></strong>
            
            <p class="mb-1 text-muted small">Tháng/Năm:</p>
            <strong id="modal_ky_hoa_don" class="d-block"></strong>
        </div>
        
        <div class="col-6">
            <p class="mb-1 text-muted small">Tổng tiền:</p>
            <strong id="modal_tong_tien" class="d-block mb-2 text-dark"></strong>
            
            <p class="mb-1 text-muted small">Đã thanh toán:</p>
            <strong id="modal_da_thanh_toan" class="d-block text-success">0đ</strong>
        </div>
    </div>
    
    <div class="mt-3 pt-2 border-top">
        <p class="mb-1 text-muted small">Còn lại:</p>
        <strong id="modal_con_lai" class="text-danger fs-5"></strong>
    </div>
</div>

                    <div class="mb-3">
                        <label class="fw-bold">Số tiền thanh toán (VNĐ) *</label>
  <input type="text" 
       name="so_tien" 
       id="modal_so_tien" 
       class="form-control fw-bold text-success" 
       onkeyup="formatCurrency(this)" 
       readonly>
         <small class="text-muted mt-1 d-block" id="max_payment_text">
    <i class="fa fa-check-circle"></i> 
    Ghi nhận thu đủ: <strong><span id="max_val"></span></strong> vào hệ thống.
</small>
                    </div>

                 <div class="mb-3">
    <label class="fw-bold">Phương thức thanh toán *</label>
    <select name="phuong_thuc" id="select_phuong_thuc" class="form-select" onchange="hienThiGhiChu()">
        <option value="tien_mat" data-icon="fa-money-bill">Tiền mặt</option>
        <option value="chuyen_khoan" data-icon="fa-university">Chuyển khoản</option>
      
    </select>
 
</div>
<div id="transfer-info" class="p-3 mb-3 border border-success rounded" style="display: none; background-color: #f0fdf4;">
    <h6 class="fw-bold text-success">
        <i class="fa fa-university me-1"></i> Thông tin chuyển khoản
    </h6>
    <div class="row">
        <div class="col-6 mb-2">
            <label class="small fw-bold">Ngân hàng</label>
            <input type="text" name="bank_name" class="form-control form-control-sm border-success" placeholder="Ví dụ: Vietcombank">
        </div>
        <div class="col-6 mb-2">
            <label class="small fw-bold">Số giao dịch/Mã</label>
            <input type="text" name="transaction_code" class="form-control form-control-sm border-success" placeholder="Mã giao dịch">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="fw-bold">Ngày thanh toán *</label>
        <input type="date" name="ngay_thanh_toan" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="fw-bold">Ghi chú</label>
        <input type="text" name="ghi_chu" class="form-control" placeholder="Ghi chú về giao dịch...">
    </div>
</div>
          <div class="mb-3">
    <label class="fw-bold">Ảnh biên lai thanh toán</label>
    
   

    <input type="file" name="anh_bien_lai" id="file-upload" class="d-none" accept="image/*" onchange="hienThiTenFile(this)">
<div id="image-preview-wrapper" class="mb-3 text-center" style="display: none;">
    <img id="image-preview" src="#" alt="Xem trước ảnh" style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #ddd;">
    <button type="button" class="btn btn-sm btn-danger mt-2 d-block mx-auto" onclick="xoaAnh()">Xóa ảnh</button>
</div>
    <button type="button" class="btn btn-outline-secondary w-100" onclick="document.getElementById('file-upload').click();">
        <i class="fa fa-upload me-2"></i> Chọn ảnh
    </button>
    
    <p id="file-name-display" class="small text-muted mt-2 mb-0"></p>
    <small class="text-muted"><i class="fa fa-info-circle"></i> Tải lên ảnh biên lai để xác nhận giao dịch (tùy chọn)</small>
</div>

                  
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-dark">Xác nhận thanh toán</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function hienThiGhiChu() {
    var phuongThuc = document.getElementById('select_phuong_thuc').value;
    var transferInfo = document.getElementById('transfer-info');

    if (phuongThuc === 'chuyen_khoan') {
        transferInfo.style.display = 'block';
    } else {
        transferInfo.style.display = 'none';
    }
}
function hienThiTenFile(input) {
    var fileNameDisplay = document.getElementById('file-name-display');
    var previewWrapper = document.getElementById('image-preview-wrapper');
    var previewImg = document.getElementById('image-preview');

    if (input.files && input.files[0]) {
        fileNameDisplay.innerText = "Đã chọn: " + input.files[0].name;

        var reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewWrapper.style.display = 'block'; 
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function xoaAnh() {
    document.getElementById('file-upload').value = ''; // Reset input file
    document.getElementById('image-preview-wrapper').style.display = 'none';
    document.getElementById('file-name-display').innerText = '';
}
function openPaymentModal(id, maHd, ky, tong, daThanhToan, conLaiSo) {
    var soTienRaw = parseFloat(String(conLaiSo).replace(/[^0-9.-]+/g, ""));
    
    document.getElementById('modal_hoa_don_id').value = id;
    document.getElementById('modal_ma_hd').innerText = maHd;
    document.getElementById('modal_ky_hoa_don').innerText = ky;
    document.getElementById('modal_tong_tien').innerText = tong;
    document.getElementById('modal_da_thanh_toan').innerText = daThanhToan;
    document.getElementById('modal_con_lai').innerText = conLaiSo;

    document.getElementById('display_so_tien').innerText = soTienRaw.toLocaleString('vi-VN');
    
    document.getElementById('modal_so_tien').value = soTienRaw;
    
    document.getElementById('max_val').innerText = soTienRaw.toLocaleString('vi-VN') + " đ";
    var soTienTho = parseInt(con_lai); 

    var inputElement = document.getElementById('modal_so_tien');
    inputElement.value = formatNumberToCurrency(soTienTho);

    document.getElementById('hidden_so_tien_thuc').value = soTienTho;
}





function showPaymentError(message) {
    var errorBox = document.getElementById('payment-error-box');
    errorBox.innerText = message;
    errorBox.style.display = 'block';
}

function clearPaymentError() {
    var errorBox = document.getElementById('payment-error-box');
    errorBox.style.display = 'none';
}

document.getElementById('paymentModal').addEventListener('hidden.bs.modal', function () {
    clearPaymentError();
});</script>

