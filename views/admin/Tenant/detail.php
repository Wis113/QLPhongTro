<?php
if (!function_exists('h')) {
    function h($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
}

if (!$nt): ?>
  <div class="alert alert-danger m-3 text-center small">Không tìm thấy dữ liệu yêu cầu.</div>
<?php else: ?>
<div class="p-3">
    <h6 class="text-secondary text-uppercase small border-bottom pb-2 mb-2 fw-bold"><i class="fa fa-id-card me-2"></i>Thông tin cá nhân</h6>
    <table class="table table-sm table-striped table-bordered mb-3 small">
        <tr><th style="width:140px;" class="bg-light text-end pe-2">Họ và tên:</th><td class="fw-bold text-dark"><?= h($nt['ho_ten']) ?></td></tr>
        <tr><th class="bg-light text-end pe-2">Số điện thoại:</th><td><?= h($nt['so_dien_thoai'] ?: '—') ?></td></tr>
        <tr><th class="bg-light text-end pe-2">Số CCCD / CMND:</th><td><?= h($nt['cccd'] ?: '—') ?></td></tr>
        <tr><th class="bg-light text-end pe-2">Giới tính:</th>
            <td><?php $gt = strtolower(trim($nt['gioi_tinh'] ?? ''));
                if ($gt === 'nam') { echo 'Nam'; 
                } elseif ($gt === 'nu' || $gt === 'nữ') { echo 'Nữ';
                } else { echo '—';}?> </td>

        </tr>
        <tr><th class="bg-light text-end pe-2">Ngày sinh:</th><td><?= $nt['ngay_sinh'] ? date('d/m/Y', strtotime($nt['ngay_sinh'])) : '—' ?></td></tr>
        <tr><th class="bg-light text-end pe-2">Ngày vào ở:</th><td><?= $nt['ngay_vao'] ? date('d/m/Y', strtotime($nt['ngay_vao'])) : '—' ?></td></tr>
        <tr><th class="bg-light text-end pe-2">Địa chỉ gốc:</th><td><?= h($nt['dia_chi'] ? nl2br($nt['dia_chi']) : '—') ?></td></tr>
    </table>

    <h6 class="text-secondary text-uppercase small border-bottom pb-2 mb-2 fw-bold"><i class="fa fa-link me-2"></i>Tài khoản liên kết</h6>
    <table class="table table-sm table-bordered mb-3 small">
        <tr><th style="width:140px;" class="bg-light text-end pe-2">Tên tài khoản:</th><td><?= h($nt['ten_tk'] ?: 'Hồ sơ tự do (Chưa kết nối tài khoản)') ?></td></tr>
        <tr><th class="bg-light text-end pe-2">Địa chỉ Email:</th><td><?= h($nt['email'] ?: '—') ?></td></tr>
    </table>

    <h6 class="text-secondary text-uppercase small border-bottom pb-2 mb-2 fw-bold"><i class="fa fa-file-contract me-2"></i>Thông tin phòng đang ở</h6>
    <?php if (!empty($nt['phong_dang_thue'])): ?>
        <div class="p-3 rounded-3" style="background-color: #e8f4fd; border-left: 4px solid #3498db;">
            <div class="row g-2 small">
                <div class="col-6"><strong>Tên phòng:</strong> <span class="text-primary fw-bold"><?= h($nt['phong_dang_thue']) ?></span></div>
                <div class="col-6"><strong>Giá thuê gốc:</strong> <span class="text-danger fw-bold"><?= number_format($nt['gia_thue_hd'], 0, ',', '.') ?>đ</span></div>
                <div class="col-12 mt-2 pt-2 border-top"><small class="text-muted"><i class="fa fa-clock me-1"></i>Thời hạn hợp đồng: <?= date('d/m/Y', strtotime($nt['ngay_bat_dau'])) ?> đến <?= date('d/m/Y', strtotime($nt['ngay_ket_thuc'])) ?></small></div>
            </div>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0 ps-1"><i class="fa fa-info-circle me-1"></i>Khách thuê này hiện chưa được gán vào hợp đồng thuê phòng nào.</p>
    <?php endif; ?>
</div>
<?php endif; ?>