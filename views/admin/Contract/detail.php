<?php
if (!$hd): ?>
    <div class="alert alert-danger text-center m-4" role="alert">
        <i class="fa fa-exclamation-triangle me-2"></i> Lỗi: Không tìm thấy dữ liệu hoặc hợp đồng ở ghép này không tồn tại trên hệ thống.
    </div>
<?php 
else: 
    $r = $hd;
    
    $ngay_bd = !empty($r['ngay_bat_dau']) ? date('d/m/Y', strtotime($r['ngay_bat_dau'])) : '.../.../20...';
    $ngay_kt = !empty($r['ngay_ket_thuc']) ? date('d/m/Y', strtotime($r['ngay_ket_thuc'])) : '.../.../20...';
    
    $thoi_han_chuoi = ".........";
    if (!empty($r['ngay_bat_dau']) && !empty($r['ngay_ket_thuc'])) {
        $bd = new DateTime($r['ngay_bat_dau']);
        $kt = new DateTime($r['ngay_ket_thuc']);
        $diff = $bd->diff($kt);
        if ($diff->y > 0) {
            $thoi_han_chuoi = ($diff->y * 12 + $diff->m) . " tháng";
        } elseif ($diff->m > 0) {
            $thoi_han_chuoi = $diff->m . " tháng";
        } else {
            $thoi_han_chuoi = $diff->days . " ngày";
        }
    }
?>

<style>
    .contract-print-view {
        background-color: #fff;
        padding: 45px 55px;
        font-family: "Times New Roman", Times, serif;
        font-size: 13.5pt;
        line-height: 1.6;
        color: #000;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
        max-width: 850px;
        margin: 15px auto;
    }
    .c-national-title {
        text-align: center;
        font-weight: bold;
        font-size: 12pt;
        text-transform: uppercase;
        line-height: 1.3;
    }
    .c-national-subtitle {
        text-align: center;
        font-weight: bold;
        font-size: 13pt;
        line-height: 1.3;
    }
    .c-main-title {
        font-size: 16pt;
        font-weight: bold;
        text-transform: uppercase;
        margin-top: 30px;
        margin-bottom: 25px;
        text-align: center;
        letter-spacing: 0.5px;
    }
    .c-item-title {
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 6px;
        text-transform: uppercase;
    }
    .c-section-law {
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 6px;
    }
    .text-justify {
        text-align: justify;
    }
    .indent-line {
        text-align: justify;
        text-indent: 24px;
        margin-bottom: 4px;
    }
    .dotted-underline {
        border-bottom: 1px dotted #000;
        display: inline-block;
    }
    .info-line {
        display: flex;
        align-items: flex-end;
        margin-bottom: 4px;
        width: 100%;
    }
    .info-label {
        white-space: nowrap;
        padding-right: 4px;
    }
    .info-content {
        flex-grow: 1;
        border-bottom: 1px dotted #000;
        padding-left: 4px;
        word-break: break-all;
    }
    .member-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }
    .member-table th, .member-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        font-size: 12pt;
        text-align: center;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        .contract-print-view, .contract-print-view * {
            visibility: visible;
        }
        .contract-print-view {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
            padding: 0;
            margin: 0;
        }
        .no-print-area {
            display: none !important;
        }
    }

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
</style>

<div class="container-fluid">

    <div class="contract-print-view border">
        
        <div class="c-national-title">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
        <div class="c-national-subtitle">Độc lập – Tự do – Hạnh phúc</div>
        <div style="width: 150px; border-top: 1px solid #000; margin: 5px auto 20px auto;"></div>

        <h1 class="c-main-title">HỢP ĐỒNG THUÊ PHÒNG TRỌ Ở GHÉP</h1>

        <p class="text-justify mb-3">
            Hôm nay, ngày <span class="dotted-underline text-center" style="width: 40px;"><?= date('d') ?></span> 
            tháng <span class="dotted-underline text-center" style="width: 40px;"><?= date('m') ?></span> 
            năm <span class="dotted-underline text-center" style="width: 60px;"><?= date('Y') ?></span>, 
            tại địa chỉ văn phòng điều hành hệ thống, chúng tôi gồm có các bên:
        </p>

        <div class="c-item-title">BÊN CHO THUÊ (BÊN A):</div>
        <div class="info-line">
            <span class="info-label">Họ và tên chủ nhà / Đại diện:</span>
            <span class="info-content fw-bold">BAN QUẢN LÝ  PHÒNG TRỌ</span>
        </div>
        <div class="info-line">
            <span class="info-label">Điện thoại liên hệ:</span>
            <span class="info-content">0900.XXX.XXX</span>
        </div>
        

        <div class="c-item-title">ĐẠI DIỆN NHÓM THUÊ (BÊN B):</div>
        <div class="info-line">
            <span class="info-label">Họ và tên người đại diện:</span>
            <span class="info-content fw-bold text-uppercase"><?= htmlspecialchars($r['ho_ten'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="info-line">
            <span class="info-label">Số điện thoại di động:</span>
            <span class="info-content"><?= !empty($r['so_dien_thoai']) ? htmlspecialchars($r['so_dien_thoai'], ENT_QUOTES, 'UTF-8') : '................................................' ?></span>
        </div>
        <div class="info-line">
            <span class="info-label">Số CMND / CCCD:</span>
            <span class="info-content"><?= !empty($r['cccd']) ? htmlspecialchars($r['cccd'], ENT_QUOTES, 'UTF-8') : '................................................' ?></span>
        </div>
        <div class="info-line">
            <span class="info-label">Địa chỉ thường trú đăng ký:</span>
            <span class="info-content"><?= !empty($r['dia_chi']) ? htmlspecialchars($r['dia_chi'], ENT_QUOTES, 'UTF-8') : '................................................' ?></span>
        </div>

        <div class="c-item-title" style="margin-top: 20px;">DANH SÁCH NGƯỜI Ở GHÉP LIÊN ĐỚI (BÊN C):</div>
        <p class="text-justify mb-1" style="font-style: italic; font-size: 11.5pt; color: #444;">(Các thành viên cùng chung sống tại phòng trọ dưới sự bảo lãnh và đại diện của Bên B)</p>
        
        <table class="member-table">
            <thead>
                <tr>
                    <th style="width: 5%;">STT</th>
                    <th style="width: 25%;">Họ và tên </th>
                    <th style="width: 25%;">Số CMND/CCCD</th>
                    <th style="width: 20%;">Điện thoại</th>
                    <th style="width: 25%;">Địa chỉ</th>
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
                    <td><?= $tv ? htmlspecialchars($tv['ho_ten'], ENT_QUOTES, 'UTF-8') : '' ?></td>
                    <td><?= $tv ? htmlspecialchars($tv['cccd'], ENT_QUOTES, 'UTF-8') : '' ?></td>
                    <td><?= $tv ? htmlspecialchars($tv['so_dien_thoai'], ENT_QUOTES, 'UTF-8') : '' ?></td>
                    <td><?= $tv ? htmlspecialchars($tv['dia_chi'] ?? '', ENT_QUOTES, 'UTF-8') : '' ?></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <p class="text-justify my-2">Các bên cùng tự nguyện thống nhất thỏa thuận lập hợp đồng thuê trọ với nội dung chi tiết như sau:</p>

        <div class="c-section-law">Điều 1. PHÒNG THUÊ VÀ THỜI HẠN</div>
        <div class="indent-line">
            1.1. Bên A đồng ý cho Bên B và Bên C thuê căn phòng trọ ký hiệu: <strong>Phòng số <?= htmlspecialchars($r['ten_phong'] ?? '—', ENT_QUOTES, 'UTF-8') ?></strong>.
        </div>
        <div class="indent-line">
            1.2. Thời hạn thuê cố định căn cứ theo thỏa thuận là: <strong><?= $thoi_han_chuoi ?></strong>. Kể từ ngày mốc tính <strong><?= $ngay_bd ?></strong> cho đến ngày hoàn thành bàn giao là <strong><?= $ngay_kt ?></strong>.
        </div>

        <div class="c-section-law">Điều 2. CHI PHÍ VÀ ĐẶT CỌC</div>
        <div class="indent-line">
            2.1. Giá thuê phòng trọ áp dụng cố định trong kỳ hạn: <strong><?= number_format($r['gia_thue'] ?? 0, 0, ',', '.') ?> VNĐ / tháng</strong>.
        </div>
        <div class="indent-line">
            2.2. Số tiền bảo đảm tài sản thiết bị (Tiền đặt cọc): <strong><?= number_format($r['tien_coc'] ?? 0, 0, ',', '.') ?> VNĐ</strong>.
        </div>
        <div class="indent-line">
            2.3. Hạn đóng tiền phòng định kỳ: Vào ngày <strong><?= (int)($r['ngay_thanh_toan'] ?? 5) ?></strong> hàng tháng thông qua hóa đơn phần mềm.
        </div>

        <div class="c-section-law">Điều 3. QUY ĐỊNH TRÁCH NHIỆM CHUNG TRONG Ở GHÉP</div>
        <div class="indent-line">
            3.1. Số lượng người ở ghép tối đa tại căn phòng này quy định là: <strong><?= !empty($r['so_nguoi_toi_da']) ? htmlspecialchars($r['so_nguoi_toi_da'], ENT_QUOTES, 'UTF-8') : '...' ?></strong> người. Không được tự ý tăng thêm người ở khi chưa có sự chấp thuận bằng văn bản của Bên A.
        </div>
        <div class="indent-line">
            3.2. Khi thành viên Bên C rời nhóm: Phải thực hiện báo trước 15 ngày. Bên B có trách nhiệm tìm người thay thế và làm việc với Bên A để cập nhật lại thông tin hồ sơ căn cước công dân.
        </div>
        <div class="indent-line">
            3.3. Khoản tiền cọc quy định tại Điều 2 là tài sản chung của cả nhóm. Khi tiến hành thanh lý hợp đồng, Bên A sẽ thực hiện hoàn trả trực tiếp cho Bên B (Người đại diện ký kết). Mọi tranh chấp nội bộ thành viên Bên B và Bên C tự chịu trách nhiệm.
        </div>

        <div class="c-section-law">Điều 4. ĐIỀU KHOẢN BỔ SUNG ĐẶC BIỆT CỦA HỆ THỐNG</div>
        <div class="text-justify px-3 py-2 my-2 bg-light rounded border" style="font-size: 12.5pt; min-height: 60px; white-space: pre-wrap; font-style: italic;"><?= !empty($r['dieu_khoan']) ? htmlspecialchars($r['dieu_khoan'], ENT_QUOTES, 'UTF-8') : 'Hệ thống không ghi nhận điều khoản ràng buộc riêng biệt nào thêm.' ?></div>

        <table style="width: 100%; border-collapse: collapse; margin-top: 40px; page-break-inside: avoid;">
            <tr>
                <td style="width: 50%; text-align: center; font-weight: bold; vertical-align: top; font-size: 13pt;">
                    ĐẠI DIỆN BÊN B (BÊN THUÊ)<br>
                    <span style="font-weight: normal; font-style: italic; font-size: 11pt;">(Ký, ghi rõ họ tên và bảo lãnh Bên C)</span>
                    <div style="margin-top: 80px;">
                        <strong><?= htmlspecialchars($r['ho_ten'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                </td>
                <td style="width: 50%; text-align: center; font-weight: bold; vertical-align: top; font-size: 13pt;">
                    ĐẠI DIỆN BÊN A (CHO THUÊ)<br>
                    <span style="font-weight: normal; font-style: italic; font-size: 11pt;">(Ký tên và đóng dấu ban quản lý)</span>
                    <div style="margin-top: 80px;">
                        <strong>BAN QUẢN LÝ NHÀ TRỌ</strong>
                    </div>
                </td>
            </tr>
        </table>

    </div>
</div>
<?php endif; ?>