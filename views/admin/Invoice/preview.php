<?php
$isAdmin = (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'chu_tro');



$today = new DateTime();
$dueDate = !empty($invoice['han_thanh_toan']) ? new DateTime($invoice['han_thanh_toan']) : null;

$phiPhat = 0;
$soNgayTre = 0;

if ($dueDate && $invoice['trang_thai'] !== 'da_thanh_toan') {
    // Nếu hôm nay > ngày đến hạn -> Phạt ngay lập tức
    if ($today > $dueDate) {
        $soNgayTre = $today->diff($dueDate)->days;
        
        // Phạt 100.000đ ngay từ ngày đầu tiên quá hạn
        if ($soNgayTre >= 1) {
            $phiPhat = 100000; 
        }
    }
}

// Tổng tiền cuối cùng
$tongTienMoi = ($invoice['tong_tien'] ?? 0) + $phiPhat;
?>

<style>
@media print {
    @page {
        size: A4;
        margin: 10mm; 
    }
    body * {
        visibility: hidden;
    }

    #invoice-print, #invoice-print * {
        visibility: visible;
    }

    #invoice-print {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
        page-break-before: always; 
        page-break-inside: avoid;
    }

    .invoice-container {
        border: 1px solid #e0e0e0 !important; 
        box-shadow: none !important; 
        margin: 10px auto !important;
        width: 100% !important; 
        border-radius: 0 !important; 
        page-break-inside: avoid;;
    }

    .no-print {
        display: none !important;
    }
    /* Thiết lập nền Gradient sang trọng cho toàn bộ trang */
body {
    background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
    min-height: 100vh;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Tối ưu hóa tờ hóa đơn để nó trông nổi bật như thực thể 3D */
.invoice-container {
    background: #ffffff !important;
    border: none !important;
    /* Đổ bóng sâu tạo cảm giác chiều cao */
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    border-radius: 16px !important;
    padding: 60px !important; /* Tăng khoảng cách để tờ hóa đơn có không gian "thở" */
    margin: 40px auto !important;
}

@media (max-width: 576px){
    #invoice-print .invoice-container{
        padding: 16px !important;
        margin: 10px auto !important;
        border-radius: 10px !important;
    }
    /* Ép 2 cột thông tin (Phòng/Họ tên vs Ngày lập/Hạn) xếp dọc trên mobile */
    .invoice-container div[style*="grid-template-columns"]{
        display: block !important;
    }
    .invoice-container table td{
        font-size: 12px !important;
        padding: 6px !important;
    }
    .invoice-container h2{ font-size: 18px !important; }
}

}
</style>


<div id="invoice-print" style="background: #fff;">
<div class="invoice-container" style="max-width: 700px; margin: 30px auto; padding: 40px; border: 1px solid #e0e0e0; font-family: 'Segoe UI', Arial, sans-serif; color: #333; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    
    <div style="text-align: center; margin-bottom: 10px; border-bottom: 2px solid #003366; padding-bottom: 20px;">
      
        <h2 style="color: #003366; margin: 20px 0 5px 0; text-transform: uppercase;"><b>HÓA ĐƠN TIỀN NHÀ</b></h2>
        <p style="margin: 5px 0; font-weight: bold;">Tháng <?= $invoice['thang'] ?? '' ?>/<?= $invoice['nam'] ?? '' ?></p>
        <p style="margin: 0; font-size: 13px; color: #666; font-style: italic;">
            (Từ ngày 01/<?= $invoice['thang'] ?>/<?= $invoice['nam'] ?> đến ngày <?= cal_days_in_month(CAL_GREGORIAN, (int)$invoice['thang'], (int)$invoice['nam']) ?>/<?= $invoice['thang'] ?>/<?= $invoice['nam'] ?>)
        </p>
    </div>

  <div style="margin-bottom: 15px; font-size: 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px;">
    <div>
        <p style="margin: 5px 0;"><strong>Phòng:</strong> <?= htmlspecialchars($invoice['ten_phong'] ?? '') ?></p>
        <p style="margin: 5px 0;"><strong>Họ và tên:</strong> <?= htmlspecialchars($invoice['ho_ten'] ?? '') ?></p>
        <p style="margin: 5px 0;"><strong>Kỳ thanh toán:</strong> Tháng <?= $invoice['thang'] ?? '' ?>/<?= $invoice['nam'] ?? '' ?></p>
    </div>

    <div>
   <p style="margin: 5px 0;">
    <strong>Ngày lập:</strong> 
    <?= !empty($invoice['ngay_tao']) ? date('d/m/Y', strtotime($invoice['ngay_tao'])) : date('d/m/Y') ?>
</p>
        <p style="margin: 5px 0;"><strong>Ngày đến hạn:</strong> <?= !empty($invoice['han_thanh_toan']) ? date('d/m/Y', strtotime($invoice['han_thanh_toan'])) : 'Chưa cập nhật' ?></p>
 <p style="margin: 5px 0;">
    <strong>Trạng thái:</strong> 
    <?php if ($invoice['trang_thai'] == 'da_thanh_toan'): ?>
        <span style="padding: 2px 8px; border-radius: 4px; background-color: #d4edda; color: #155724;">Đã thanh toán</span>
    
 
    
    <?php elseif ($soNgayTre >= 1): ?>
        <span style="padding: 2px 8px; border-radius: 4px; background-color: #DC3545; color: #ffffff; font-weight: bold;">
            Quá hạn thanh toán
        </span>
        
    <?php else: ?>
        <span style="padding: 2px 8px; border-radius: 4px; background-color: #f8d7da; color: #721c24;">Chưa thanh toán</span>
    <?php endif; ?>
</p>
    </div>
</div>
 

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 25px; font-size: 14px;">
        <?php $stt = 1; ?>
        <tr style="background: #f8f9fa;">
            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><strong><?= $stt++ ?>. Tiền phòng</strong></td>
            <td style="text-align: right; padding: 10px; border-bottom: 1px solid #ddd;"><strong><?= number_format($invoice['tien_phong'] ?? 0, 0, ',', '.') ?></strong></td>
        </tr>
        
   <?php if (!empty($invoice['dich_vu'])): 
    foreach ($invoice['dich_vu'] as $dv):
        if (in_array($dv['ten_dich_vu'], ['Điện', 'Nước'])) continue; ?>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #eee;">
            <?= $stt++ ?>. <?= htmlspecialchars($dv['ten_dich_vu']) ?>
            
     
            <?php if ($dv['ten_dich_vu'] == 'Gửi xe'): ?>
                (Số lượng: <?= $dv['so_luong'] ?>)
            <?php endif; ?>
        </td>
        <td style="text-align: right; padding: 10px; border-bottom: 1px solid #eee;">
            <?= number_format($dv['thanh_tien'], 0, ',', '.') ?>
        </td>
    </tr>
<?php endforeach; endif; ?>

<tr>
    <td style="padding: 10px; border-bottom: 1px solid #eee;">
        <?= $stt++ ?>. Tiền nước 
        <div style="font-size: 11px; color: #666; margin-top: 2px;">
            (CS cũ: <?= number_format($invoice['chi_so_nuoc_cu'] ?? 0, 2, '.', ',') ?> - 
             CS mới: <?= number_format($invoice['chi_so_nuoc_moi'] ?? 0, 2, '.', ',') ?> - 
             SD: <?= $soLuongNuoc = ($invoice['chi_so_nuoc_moi'] - $invoice['chi_so_nuoc_cu']); ?> khối 
             x <?= number_format($invoice['don_gia_nuoc'] ?? 0, 0, ',', '.') ?>đ)
        </div>
    </td>
    <td style="text-align: right; padding: 10px; border-bottom: 1px solid #eee;">
        <?= number_format($invoice['tien_nuoc'] ?? 0, 0, ',', '.') ?>
    </td>
</tr>

<tr>
    <td style="padding: 10px; border-bottom: 1px solid #eee;">
        <?= $stt++ ?>. Tiền điện 
        <div style="font-size: 11px; color: #666; margin-top: 2px;">
            (CS cũ: <?= number_format($invoice['chi_so_dien_cu'] ?? 0, 2, '.', ',') ?> - 
             CS mới: <?= number_format($invoice['chi_so_dien_moi'] ?? 0, 2, '.', ',') ?> - 
             SD: <?= $soLuongDien = ($invoice['chi_so_dien_moi'] - $invoice['chi_so_dien_cu']); ?> kWh 
             x <?= number_format($invoice['don_gia_dien'] ?? 0, 0, ',', '.') ?>đ)
        </div>
    </td>
    <td style="text-align: right; padding: 10px; border-bottom: 1px solid #eee;">
        <?= number_format($invoice['tien_dien'] ?? 0, 0, ',', '.') ?>
    </td>
</tr>
<?php if ($phiPhat > 0): ?>
<tr>
    <td style="padding: 10px; border-bottom: 1px solid #eee; color: #DC3545;">
        <?= $stt++ ?>. <strong>Phí phạt quá hạn</strong> 
        <div style="font-size: 11px; color: #666; margin-top: 2px;">
            Phạt cố định theo quy định
        </div>
    </td>
    <td style="text-align: right; padding: 10px; border-bottom: 1px solid #eee; color: #DC3545;">
        <?= number_format($phiPhat, 0, ',', '.') ?>
    </td>
</tr>
<?php endif; ?>
        <?php if (!empty($invoice['phi_phat_sinh'])): 
    foreach ($invoice['phi_phat_sinh'] as $phi): ?>
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #eee;">
                <?= $stt++ ?>. <?= htmlspecialchars($phi['mo_ta']) ?>
            </td>
            <td style="text-align: right; padding: 10px; border-bottom: 1px solid #eee;">
                <?= number_format($phi['so_tien'], 0, ',', '.') ?>
            </td>
        </tr>
    <?php endforeach; 
endif; ?>
    </table>

  <div style="border-top: 2px solid #333; padding-top: 15px; margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: baseline;">
     <h3 style="margin: 0; color: #003366; text-transform: uppercase;"><b>TỔNG CỘNG</b></h3>
<h2 style="margin: 0; color: #DC3545; font-size: 24px;">
    <b> <?= number_format($tongTienMoi, 0, ',', '.') ?>đ</b>
</h2>
    </div>
   
</div>

<div style="margin-top: 25px; padding: 25px; background: linear-gradient(145deg, #f8f9fa, #ffffff); border: 1px solid #e9ecef; border-radius: 16px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h4 style="margin: 0 0 15px 0; color: #003366; font-size: 16px; text-transform: uppercase;">
        <i class="fas fa-shield-alt"></i> Phương thức thanh toán
    </h4>
    <p style="font-size: 13px; color: #666; margin-bottom: 20px;">
        Vui lòng sử dụng phương thức thanh toán tự động để hệ thống cập nhật trạng thái ngay lập tức.
    </p>
<div style="margin-bottom: 20px; padding: 15px; border-left: 4px solid #DC3545; background-color: #fff5f5; text-align: left;">
    <p style="margin: 0; color: #DC3545; font-size: 14px;">
        <i class="fas fa-exclamation-triangle"></i> <strong>Lưu ý:</strong> 
        Hạn thanh toán là ngày <strong><?= !empty($invoice['han_thanh_toan']) ? date('d/m/Y', strtotime($invoice['han_thanh_toan'])) : '...' ?></strong>. 
        Quá thời hạn trên, hệ thống sẽ tự động áp dụng phí phạt <strong>100.000đ</strong> theo quy định. Vui lòng thanh toán đúng hạn!
    </p>
</div>
    <button type="button" 
            data-id="<?= $invoice['id'] ?>" 
            onclick="createPayOSLink(this)" 
            style="background: linear-gradient(to right, #007bff, #0056b3); color: white; padding: 15px 30px; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; box-shadow: 0 4px 10px rgba(0,123,255,0.3); transition: transform 0.2s, box-shadow 0.2s; width: 100%; max-width: 350px;">
        <i class="fas fa-wallet" style="margin-right: 8px;"></i> THANH TOÁN TỰ ĐỘNG
    </button>
</div>
</div>

    

  
    </div>
</div>

</div>


<?php if ($isAdmin): ?>
    <div class="no-print" style="text-align: center; padding-top: 10px; display: flex; justify-content: center; align-items: center; gap: 10px;">
        
        <button onclick="printInvoice()" style="padding: 10px 20px; background-color: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-download"></i> Tải file
        </button>
<div style="display: inline-block; margin: 0;">
    <input type="hidden" id="hd_id" value="<?= htmlspecialchars($invoice['id'] ?? '') ?>">
    <button type="button" onclick="guiHoaDon()" style="padding: 10px 20px; background-color: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer;">
        <i class="fas fa-paper-plane"></i> Gửi hóa đơn
    </button>
</div>

<?php if (!empty($danh_sach_hoa_don) && is_array($danh_sach_hoa_don)): ?>
    <table class="table">
        <?php foreach ($danh_sach_hoa_don as $nguoi_thue): ?>
            <tr>
                <td>Hóa đơn cũ: <?= htmlspecialchars($nguoi_thue['thang'] ?? '') ?>/<?= htmlspecialchars($nguoi_thue['nam'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php endif; ?>

        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 10px 20px; background-color: #6c757d; color: #fff; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-times"></i> Đóng
        </button>
    </div>
<?php endif; ?>


<script>
function printInvoice() {
    window.print();
}
</script>
<script>

function guiHoaDon() {
    const hoaDonId = document.getElementById('hd_id').value;
    
    // 1. Hiển thị thông báo đang chờ
    Swal.fire({
        title: 'Đang gửi...',
        text: 'Hệ thống đang gửi hóa đơn, vui lòng đợi!',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    // 2. Gửi request đến file xử lý
    fetch('/QLPHONGTRO/action/send_invoice.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'hoa_don_id=' + hoaDonId
    })
    .then(response => response.text()) // Nhận phản hồi
    .then(data => {
        // 3. Hiển thị thông báo thành công
        Swal.fire({
            icon: 'success',
            title: 'Thông báo',
            text: 'Hóa đơn đã được gửi đi thành công!',
            confirmButtonText: 'Đóng'
        });
    })
    .catch(error => {
        Swal.fire('Lỗi', 'Không thể gửi hóa đơn, vui lòng thử lại!', 'error');
    });
}

function createPayOSLink(buttonElement) {
    // Lấy ID từ thuộc tính data-id của chính nút vừa nhấn
    const hoaDonId = buttonElement.getAttribute('data-id');
    
    if (!hoaDonId) {
        alert("Lỗi: Không tìm thấy ID hóa đơn!");
        return;
    }

    buttonElement.disabled = true;
    buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tạo...';

    fetch('/QLPHONGTRO/action/create_payment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ orderCode: parseInt(hoaDonId) }) // Gửi ID đúng hóa đơn
    })
    .then(response => response.json())
    .then(data => {
        if (data.data && data.data.checkoutUrl) {
            window.location.href = data.data.checkoutUrl;
        } else {
            alert("Lỗi: " + (data.desc || "Không tạo được link"));
            buttonElement.disabled = false;
            buttonElement.innerHTML = '<i class="fas fa-wallet"></i> THANH TOÁN TỰ ĐỘNG QUA PAYOS';
        }
    })
    .catch(err => {
        console.error(err);
        alert("Lỗi server!");
        buttonElement.disabled = false;
        buttonElement.innerHTML = '<i class="fas fa-wallet"></i> THANH TOÁN TỰ ĐỘNG QUA PAYOS';
    });
}
</script> 