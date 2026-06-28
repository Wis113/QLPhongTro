<?php


if (!$hd):
?>
<div class="alert alert-warning m-3">
    <i class="fa fa-exclamation-triangle me-2"></i>
    Không tìm thấy hợp đồng đang hiệu lực cho tài khoản này.
</div>
<?php
else:
    $r = $hd;

    $ngay_bd = !empty($r['ngay_bat_dau']) ? date('d/m/Y', strtotime($r['ngay_bat_dau'])) : '.../.../...';
    $ngay_kt = !empty($r['ngay_ket_thuc']) ? date('d/m/Y', strtotime($r['ngay_ket_thuc'])) : '.../.../...';

    $thoi_han_chuoi = '.........';
    if (!empty($r['ngay_bat_dau']) && !empty($r['ngay_ket_thuc'])) {
        $bd   = new DateTime($r['ngay_bat_dau']);
        $kt   = new DateTime($r['ngay_ket_thuc']);
        $diff = $bd->diff($kt);
        if ($diff->y > 0)      $thoi_han_chuoi = ($diff->y * 12 + $diff->m) . ' tháng';
        elseif ($diff->m > 0)  $thoi_han_chuoi = $diff->m . ' tháng';
        else                   $thoi_han_chuoi = $diff->days . ' ngày';
    }

    function hcp($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>


<div class="contract-inner">

    <div class="c-national-title">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
    <div class="c-national-subtitle">Độc lập – Tự do – Hạnh phúc</div>
    <div style="width:130px;border-top:1px solid #000;margin:5px auto 20px;"></div>

    <h1 class="c-main-title">HỢP ĐỒNG THUÊ PHÒNG TRỌ Ở GHÉP</h1>

    <p class="text-justify mb-3">
        Hôm nay, ngày <u><?= date('d') ?></u> tháng <u><?= date('m') ?></u>
        năm <u><?= date('Y') ?></u>,
        tại địa chỉ văn phòng điều hành hệ thống, chúng tôi gồm có các bên:
    </p>

    <!-- Bên A -->
    <div class="c-item-title">BÊN CHO THUÊ (BÊN A):</div>
    <div class="info-line">
        <span class="info-label">Họ và tên chủ nhà / Đại diện:</span>
        <span class="info-content fw-bold">BAN QUẢN LÝ PHÒNG TRỌ</span>
    </div>
    <div class="info-line">
        <span class="info-label">Điện thoại liên hệ:</span>
        <span class="info-content">0900.XXX.XXX</span>
    </div>

    <!-- Bên B -->
    <div class="c-item-title">ĐẠI DIỆN NHÓM THUÊ (BÊN B):</div>
    <div class="info-line">
        <span class="info-label">Họ và tên người đại diện:</span>
        <span class="info-content fw-bold text-uppercase"><?= hcp($r['ho_ten']) ?></span>
    </div>
    <div class="info-line">
        <span class="info-label">Số điện thoại di động:</span>
        <span class="info-content"><?= !empty($r['so_dien_thoai']) ? hcp($r['so_dien_thoai']) : '................................................' ?></span>
    </div>
    <div class="info-line">
        <span class="info-label">Số CMND / CCCD:</span>
        <span class="info-content"><?= !empty($r['cccd']) ? hcp($r['cccd']) : '................................................' ?></span>
    </div>
    <div class="info-line">
        <span class="info-label">Địa chỉ thường trú đăng ký:</span>
        <span class="info-content"><?= !empty($r['dia_chi']) ? hcp($r['dia_chi']) : '................................................' ?></span>
    </div>

    <!-- Bên C -->
    <div class="c-item-title" style="margin-top:18px;">DANH SÁCH NGƯỜI Ở GHÉP LIÊN ĐỚI (BÊN C):</div>
    <p style="font-style:italic;font-size:11pt;color:#555;margin-bottom:8px;">
        (Các thành viên cùng chung sống tại phòng trọ dưới sự bảo lãnh và đại diện của Bên B)
    </p>

    <table class="member-table">
        <thead>
            <tr>
                <th style="width:5%">STT</th>
                <th style="width:25%">Họ và tên</th>
                <th style="width:25%">Số CMND/CCCD</th>
                <th style="width:20%">Điện thoại</th>
                <th style="width:25%">Địa chỉ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $thanh_vien = $r['thanh_vien'] ?? [];
            $so_dong    = max(4, count($thanh_vien));
            for ($i = 0; $i < $so_dong; $i++):
                $tv = $thanh_vien[$i] ?? null;
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $tv ? hcp($tv['ho_ten'])        : '' ?></td>
                <td><?= $tv ? hcp($tv['cccd'])          : '' ?></td>
                <td><?= $tv ? hcp($tv['so_dien_thoai']) : '' ?></td>
                <td><?= $tv ? hcp($tv['dia_chi'] ?? '') : '' ?></td>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <p class="text-justify my-3">Các bên cùng tự nguyện thống nhất thỏa thuận lập hợp đồng thuê trọ với nội dung chi tiết như sau:</p>

    <!-- Điều 1 -->
    <div class="c-section-law">Điều 1. PHÒNG THUÊ VÀ THỜI HẠN</div>
    <div class="indent-line">
        1.1. Bên A đồng ý cho Bên B và Bên C thuê căn phòng trọ ký hiệu:
        <strong>Phòng số <?= hcp($r['ten_phong'] ?? '—') ?></strong>.
    </div>
    <div class="indent-line">
        1.2. Thời hạn thuê: <strong><?= $thoi_han_chuoi ?></strong>,
        từ ngày <strong><?= $ngay_bd ?></strong> đến ngày <strong><?= $ngay_kt ?></strong>.
    </div>

    <!-- Điều 2 -->
    <div class="c-section-law">Điều 2. CHI PHÍ VÀ ĐẶT CỌC</div>
    <div class="indent-line">
        2.1. Giá thuê phòng cố định: <strong><?= number_format($r['gia_thue'] ?? 0, 0, ',', '.') ?> VNĐ / tháng</strong>.
    </div>
    <div class="indent-line">
        2.2. Tiền đặt cọc bảo đảm tài sản: <strong><?= number_format($r['tien_coc'] ?? 0, 0, ',', '.') ?> VNĐ</strong>.
    </div>
    <div class="indent-line">
        2.3. Hạn đóng tiền định kỳ: Ngày <strong><?= (int)($r['ngay_thanh_toan'] ?? 5) ?></strong> hàng tháng qua hóa đơn phần mềm.
    </div>

    <!-- Điều 3 -->
    <div class="c-section-law">Điều 3. QUY ĐỊNH TRÁCH NHIỆM CHUNG TRONG Ở GHÉP</div>
    <div class="indent-line">
        3.1. Số lượng người ở ghép tối đa:
        <strong><?= !empty($r['so_nguoi_toi_da']) ? hcp($r['so_nguoi_toi_da']) : '...' ?></strong> người.
        Không được tự ý tăng thêm người khi chưa có sự chấp thuận của Bên A.
    </div>
    <div class="indent-line">
        3.2. Khi thành viên Bên C rời nhóm phải báo trước 15 ngày. Bên B chịu trách nhiệm tìm người thay thế và cập nhật hồ sơ với Bên A.
    </div>
    <div class="indent-line">
        3.3. Tiền cọc là tài sản chung của nhóm. Khi thanh lý, Bên A hoàn trả trực tiếp cho Bên B. Tranh chấp nội bộ các bên tự giải quyết.
    </div>

    <!-- Điều 4 -->
    <div class="c-section-law">Điều 4. ĐIỀU KHOẢN BỔ SUNG</div>
    <div class="text-justify px-3 py-2 my-2 rounded border"
         style="font-size:12pt;min-height:52px;white-space:pre-wrap;font-style:italic;background:#fafafa;">
        <?= !empty($r['dieu_khoan']) ? hcp($r['dieu_khoan']) : 'Không có điều khoản bổ sung.' ?>
    </div>

    <!-- Ký tên -->
    <table style="width:100%;border-collapse:collapse;margin-top:40px;">
        <tr>
            <td style="width:50%;text-align:center;font-weight:bold;font-size:12.5pt;vertical-align:top;">
                ĐẠI DIỆN BÊN B (BÊN THUÊ)<br>
                <span style="font-weight:normal;font-style:italic;font-size:10.5pt;">(Ký, ghi rõ họ tên và bảo lãnh Bên C)</span>
                <div style="margin-top:70px;"><strong><?= hcp($r['ho_ten']) ?></strong></div>
            </td>
            <td style="width:50%;text-align:center;font-weight:bold;font-size:12.5pt;vertical-align:top;">
                ĐẠI DIỆN BÊN A (CHO THUÊ)<br>
                <span style="font-weight:normal;font-style:italic;font-size:10.5pt;">(Ký tên và đóng dấu ban quản lý)</span>
                <div style="margin-top:70px;"><strong>BAN QUẢN LÝ NHÀ TRỌ</strong></div>
            </td>
        </tr>
    </table>

</div>

<style>
@media (max-width: 576px){
    .contract-print-view, .contract-inner{
        padding: 20px 14px !important;
        font-size: 11pt !important;
        margin: 10px !important;
    }
    .c-main-title{ font-size: 13pt !important; }
    .member-table{
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    .member-table th, .member-table td{
        font-size: 10.5pt;
        padding: 4px 6px;
    }
    .info-line{ flex-wrap: wrap; }
}
<?php endif; ?>
