

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
   
    <style>
        body { background-color: #f4f7f6; font-size: 14px; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; color: white; }
        .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #3498db; color: white; }
        .main-content { margin-left: 240px; padding: 20px; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border-radius: 8px; }
        .table img { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; }
        .badge-trong { background-color: #d4edda; color: #155724; }
        .badge-dangthue { background-color: #cce5ff; color: #004085; }
        .form-control, .form-select { border-radius: 6px; padding: 0.6rem; border: 1px solid #ced4da; }
        .form-control:focus, .form-select:focus { border-color: #3498db; box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25); }
        /* Nút hỗ trợ khẩn cấp */
.emergency-support {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #e74c3c;
    color: white;
    padding: 10px 20px;
    border-radius: 50px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    text-decoration: none;
    font-weight: bold;
    z-index: 1000;
    transition: background 0.3s;
}
.emergency-support:hover {
    background-color: #c0392b;
    color: white;
}

#invoiceModal .modal-content {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    height:100%;
}

/* Định nghĩa lại tờ hóa đơn */
/* Định nghĩa lại tờ hóa đơn */
#invoiceContent {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    padding: 30px !important;
    position: relative;
    
    width: 100%;
    /* Bỏ max-height cố định để nó tự giãn theo nội dung */
    max-height: none; 
    /* Đổi overflow-y thành visible hoặc hidden để mất thanh cuộn */
    overflow-y: visible; 
    display: flex;
    flex-direction: column;
}

#invoiceContent::-webkit-scrollbar {
    display: none; 
}

/* Đảm bảo nội dung body hóa đơn giãn ra */
#invoiceBody {
    flex: 1;
}

/* Tùy chỉnh thanh cuộn cho mượt */

#invoiceContent::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 10px;
}
/* Đảm bảo nút tải file luôn nằm trên mọi thứ */
.modal-footer button, 
#invoiceContent button[onclick="printInvoice()"] {
    position: relative;
    z-index: 9999 !important;
    pointer-events: auto !important;
}

/* Đảm bảo modal không bị chặn */
.modal {
    z-index: 1055 !important;
}

/* ── Modal hợp đồng ── */
        #modalHopDong .modal-dialog {
            max-width: 1000px;
        }
        #modalHopDong .modal-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 20px;
        }
        #modalHopDong .modal-title {
            font-size: 15px;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #modalHopDong .modal-title .title-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e8f4fd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            font-size: 13px;
        }
        #modalHopDong .btn-close {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #e9ecef;
            opacity: 1;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        #modalHopDong .modal-body {
            padding: 0;
            max-height: 75vh;
            overflow-y: auto;
            background: #f5f5f5;
        }

        .contract-inner {
            background: #fff;
            margin: 16px;
            padding: 40px 48px;
            font-family: "Times New Roman", Times, serif;
            font-size: 13pt;
            line-height: 1.7;
            color: #000;
            box-shadow: 0 0 6px rgba(0,0,0,0.06);
            border: 1px solid #e0e0e0;
        }
        .c-national-title {
            text-align: center;
            font-weight: bold;
            font-size: 11.5pt;
            text-transform: uppercase;
        }
        .c-national-subtitle {
            text-align: center;
            font-weight: bold;
            font-size: 12.5pt;
        }
        .c-main-title {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 26px 0 22px;
            text-align: center;
        }
        .c-item-title {
            font-weight: bold;
            margin-top: 16px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .c-section-law {
            font-weight: bold;
            margin-top: 14px;
            margin-bottom: 5px;
        }
        .text-justify { text-align: justify; }
        .indent-line { text-align: justify; text-indent: 22px; margin-bottom: 4px; }
        .info-line { display: flex; align-items: flex-end; margin-bottom: 4px; width: 100%; }
        .info-label { white-space: nowrap; padding-right: 4px; }
        .info-content { flex-grow: 1; border-bottom: 1px dotted #555; padding-left: 4px; word-break: break-all; }
        .member-table { width: 100%; border-collapse: collapse; margin: 12px 0; }
        .member-table th, .member-table td {
            border: 1px solid #333;
            padding: 5px 7px;
            font-size: 11.5pt;
            text-align: center;
        }

    #modalHopDong .modal-dialog {
        max-width: 1000px;
        width: 95%;
        margin: 1rem auto;
    }
    @media (max-width: 576px){
        #modalHopDong .modal-dialog{ width: 100%; margin: 0.5rem; }
        #invoiceContent{ padding: 16px !important; }
    }
    </style>
    
</head>
     <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/client/main/main.php';?>
<body>

<div class="container-fluid">
    <h3 class="mb-4"><b>Trang Chủ</b></h3>

   <div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 p-4"> <div class="card-header bg-transparent border-0 p-0 mb-3 fs-5 fw-bold d-flex align-items-center">
                <i class="fa-solid fa-house-user text-primary me-2"></i> Thông tin phòng
            </div>
      
     <div class="d-flex justify-content-between mb-2">
    <span class="text-secondary fw-bold fs-6">Số phòng:</span>
    <span class="fw-semibold text-dark fs-6"><?= $phong['ten_phong'] ?? 'Chưa có' ?></span>
</div>

<div class="d-flex justify-content-between mb-2">
    <span class="text-secondary fw-bold fs-6">Giá phòng:</span>
    <span class="fw-bold text-dark fs-6">
        <?= isset($phong['gia_thue']) ? number_format($phong['gia_thue'], 0, ',', '.') : '0' ?> VNĐ/tháng
    </span>
</div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-secondary fw-bold fs-6">Diện tích:</span>
                <span class="fw-semibold fs-6"><?= $phong['dien_tich'] ?? 0 ?> m²</span>
            </div>
<?php
$trangThaiMap = [
    'trong'   => 'Trống',
    'da_thue' => 'Đang thuê',
    'bao_tri' => 'Đang bảo trì'
];

$rawStatus = $phong['trang_thai'] ?? null;

$displayStatus = isset($trangThaiMap[$rawStatus]) ? $trangThaiMap[$rawStatus] : 'Chưa cập nhật';
?>

<div class="d-flex justify-content-between mb-2">
    <span class="text-secondary fw-bold fs-6">Trạng thái:</span>
    <span class="text-dark fs-6"><?= $displayStatus ?></span>
</div>

<div class="d-flex justify-content-between mb-2">
    <span class="text-secondary fw-bold fs-6">Số lượng thành viên:</span>
    <span class="fw-semibold text-dark fs-6"><?= $so_luong_thanh_vien ?? 0 ?> người</span>
</div>

<div class="d-flex justify-content-between">
    <span class="text-secondary fw-bold fs-6">Số lượng xe:</span>
    <span class="fw-semibold text-dark fs-6"><?= $so_luong_xe ?? 0 ?> xe</span>
</div>
        </div>
    </div>

        <div class="col-md-4">
            <div class="card h-100 p-4">
                <div class="card-header bg-transparent border-0 p-0 mb-3 fs-5 fw-bold d-flex align-items-center">
                    <i class="fa-regular fa-file-lines text-primary me-2"></i> Hợp đồng
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-bold fs-6">Ngày bắt đầu:</span>
                    <span class="fw-semibold fs-6">
                        <?= !empty($hopDong['ngay_bat_dau']) ? date('d/m/Y', strtotime($hopDong['ngay_bat_dau'])) : 'Chưa có' ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-bold fs-6">Ngày kết thúc:</span>
                    <span class="fw-semibold fs-6">
                        <?= !empty($hopDong['ngay_ket_thuc']) ? date('d/m/Y', strtotime($hopDong['ngay_ket_thuc'])) : 'Chưa có' ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-bold fs-6">Giá thuê:</span>
                    <span class="fw-semibold fs-6"><?= number_format($hopDong['gia_thue'] ?? 0, 0, ',', '.') ?> VNĐ/tháng</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-secondary fw-bold fs-6">Tiền cọc:</span>
                    <span class="fw-semibold fs-6"><?= number_format($hopDong['tien_coc'] ?? 0, 0, ',', '.') ?> VNĐ</span>
                </div>
                <button type="button" class="btn btn-primary" id="btnXemHopDong">
                    <i class="fa-regular fa-eye me-1"></i> Xem hợp đồng
                </button>
            </div>
        </div>

<?php if (!empty($hoaDon)): ?>
    <div class="col-md-4">
        <div class="card h-100 p-4">
            <div class="card-header bg-transparent border-0 p-0 mb-3 fs-5 fw-bold d-flex align-items-center">
                <i class="fa-solid fa-file-invoice text-primary me-2"></i> Hóa đơn chưa thanh toán
            </div>
          <div class="d-flex justify-content-between mb-2">
    <span class="text-secondary fw-bold fs-6">Số hóa đơn:</span>
    <span class="fw-semibold fs-6">
        <?php 
        if (!empty($hoaDon['id'])) {
            $date = new DateTime($hoaDon['ngay_tao'] ?? 'now'); 
            $namThang = $date->format('Ym'); 
            
            echo 'HD-' . $namThang . '-' . $hoaDon['id'];
        } else {
            echo '---';
        }
        ?>
    </span>
</div>
         <div class="d-flex justify-content-between mb-2">
    <span class="text-secondary fw-bold fs-6">Tháng:</span>
    <span class="fw-semibold fs-6">
        <?php 
            if (!empty($hoaDon['thang']) && !empty($hoaDon['nam'])) {
                echo $hoaDon['thang'] . '/' . $hoaDon['nam'];
            } else {
                echo 'Chưa xác định';
            }
        ?>
    </span>
</div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-secondary fw-bold fs-6">Tổng tiền:</span>
                <span class="fw-bold text-dark fs-6"><?= number_format($hoaDon['tong_tien'] ?? 1720000, 0, ',', '.') ?> VNĐ</span>
            </div>
             <div class="d-flex justify-content-between mb-4">
                <span class="text-secondary fw-bold fs-6">Hạn thanh toán:</span>
                <span class="fw-bold text-dark fs-6"><?= !empty($hoaDon['han_thanh_toan']) ? date('d/m/Y', strtotime($hoaDon['han_thanh_toan'])) : 'Chưa xác định' ?></span>
            </div>
            <div class="d-grid gap-2 mt-auto">
       <button type="button" class="btn btn-primary w-100" onclick="showInvoice(<?= $hoaDon['id'] ?>)">
    <i class="fa-regular fa-eye me-1"></i> Xem chi tiết
</button>
        <button class="btn btn-success" 
                data-id="<?= htmlspecialchars($hoaDon['id'] ?? '') ?>" 
            onclick="createPayOSLink(this)" >
    <i class="fa-solid fa-credit-card me-1"></i> Thanh toán
</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<a href="tel:0334478789" class="emergency-support">
    <i class="fa-solid fa-phone-volume me-2"></i> Hỗ trợ khẩn cấp: 033.447.8789
</a>
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div id="invoiceContent" style="padding: 25px !important; display: flex; flex-direction: column; min-height: 80vh;"> 
        
        <button type="button" class="btn-close" style="position: absolute; top: 15px; right: 15px;" data-bs-dismiss="modal"></button>
        
        <div id="invoiceBody" style="flex: 1;">

        
        </div>

        <div style="text-align: center; padding-top: 20px; margin-top: 20px; border-top: 1px solid #eee;">
              <button onclick="printInvoice()" style="padding: 10px 20px; background-color: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; margin: 5px;">
            <i class="fas fa-download"></i> Tải file
        </button>
            
        </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHopDong" tabindex="-1" aria-labelledby="modalHopDongLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div class="modal-title" id="modalHopDongLabel">
                    <span class="title-icon"><i class="fa fa-circle-info"></i></span>
                    Chi tiết thông tin hợp đồng
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <div class="modal-body" id="modalHopDongBody">
                <div id="contractLoading">
                    <div class="spinner-border text-primary mb-3" role="status"></div>
                    <div>Đang tải hợp đồng...</div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
 function printInvoice() {
    // Lấy nội dung hóa đơn từ trong Modal
    const element = document.getElementById('invoiceBody'); // Hoặc id của container hóa đơn trong file preview.php
    
    // Cấu hình tải file
    const opt = {
        margin:       0.5,
        filename:     'Hoa_Don_Thanh_Toan.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    // Gọi thư viện html2pdf để tải về
    html2pdf().set(opt).from(element).save();
}
function showInvoice(invoiceId) {
   const token = btoa(invoiceId); 
    fetch('admin.php?controller=invoice&action=viewPublic&token=' + token)
        .then(response => response.text())
        .then(html => {
            const invoiceBody = document.getElementById('invoiceBody');
            invoiceBody.innerHTML = html; // Chèn HTML
            
            // Tìm và chạy các thẻ script bên trong HTML vừa chèn
            const scripts = invoiceBody.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript); // Chạy script
            });

            var myModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
            myModal.show();
            
            // Gọi hàm tạo QR sau 200ms để đảm bảo DOM đã sẵn sàng
            setTimeout(function() {
                if (typeof generateQR === 'function') {
                    generateQR();
                }
            }, 200);
        });
}
function showPaymentModal() {
    var paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    paymentModal.show();
}

function confirmPayment() {
    Swal.fire({
        title: 'Đã gửi yêu cầu!',
        text: 'Chúng tôi sẽ kiểm tra và xác nhận giao dịch của bạn.',
        icon: 'success',
        confirmButtonText: 'Đóng'
    }).then(() => {
        var modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
        modal.hide();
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


<script>
document.addEventListener("DOMContentLoaded", function() {
    const btnXemHopDong = document.getElementById('btnXemHopDong');
    const modalBody = document.getElementById('modalHopDongBody');
    let daLoad = false;

    if (btnXemHopDong) {
        btnXemHopDong.addEventListener('click', function () {
            // Khởi tạo modal trực tiếp khi click để tránh lỗi chưa sẵn sàng
            const myModal = new bootstrap.Modal(document.getElementById('modalHopDong'));
            myModal.show();

            if (daLoad) return;

            fetch('admin.php?controller=home&action=viewcontract')
                .then(res => res.text())
                .then(html => {
                    modalBody.innerHTML = html;
                    daLoad = true;
                })
                .catch(err => {
                    console.error(err);
                    modalBody.innerHTML = '<div class="alert alert-danger m-3">Không thể tải hợp đồng.</div>';
                });
        });
    } else {
        console.error("Không tìm thấy nút btnXemHopDong");
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>