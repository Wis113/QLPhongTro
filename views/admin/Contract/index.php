<?php
if (!function_exists('h')) {
    function h($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }}

$tk = $thong_ke;
$stats = [
    ['label' => 'Tổng hợp đồng', 'value' => $tk['tong'] ?? 0, 'icon' => 'fa-file-invoice', 'color' => '#34495e'],
    ['label' => 'Đang hiệu lực', 'value' => $tk['hieu_luc'] ?? 0, 'icon' => 'fa-check-circle', 'color' => '#2ecc71'],
    ['label' => 'Đã thanh lý',   'value' => $tk['het_han'] ?? 0, 'icon' => 'fa-history', 'color' => '#7f8c8d'],
    ['label' => 'Đã hủy bỏ',     'value' => $tk['da_huy'] ?? 0, 'icon' => 'fa-times-circle', 'color' => '#e74c3c'],
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($page_title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; top: 0; left: 0; color: white; z-index: 1000; overflow-y: auto; }
        .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1a252f; color: #3498db; font-weight: bold; }
        .main-content { margin-left: 240px; padding: 25px; min-height: 100vh; }
        
        .stat-card { border-radius: 10px; padding: 20px; color: #fff; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .stat-card .icon { width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .stat-card .label { font-size: 12px; opacity: 0.8; text-uppercase; font-weight: 600; }
        .stat-card .value { font-size: 24px; font-weight: 700; }
        .card { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .table th { font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
        .hover-row:hover { background-color: #f1f3f5; }
        .cursor-pointer { cursor: pointer; }
        .last-border-0:last-child { border-bottom: 0 !important; }
    </style>
</head>
<body>

 <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>

    <div >
        <div class="container-fluid p-0">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fa fa-file-contract me-2 text-primary"></i><?= h($page_title) ?></h4>
                    
                </div>
                <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalThemContract">
                    <i class="fa fa-plus me-1"></i> Lập hợp đồng mới
                </button>
            </div>

            <div class="row g-3 mb-4">
                <?php foreach ($stats as $s): ?>
                <div class="col-6 col-md-3">
                    <div class="stat-card" style="background: <?= $s['color'] ?>;">
                        <div class="icon"><i class="fa <?= $s['icon'] ?>"></i></div>
                        <div>
                            <div class="label"><?= $s['label'] ?></div>
                            <div class="value"><?= $s['value'] ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-body p-3">
                    <form action="admin.php" method="GET" class="row g-2">
                        <input type="hidden" name="controller" value="contract">
                        <div class="col-md-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted"><i class="fa fa-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Tìm theo số phòng, tên hoặc SĐT khách thuê..." value="<?= h($_GET['search'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="trang_thai" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Mọi trạng thái --</option>
                                <option value="hieu_luc" <?= ($_GET['trang_thai'] ?? '') === 'hieu_luc' ? 'selected' : '' ?>>Đang hiệu lực</option>
                                <option value="het_han" <?= ($_GET['trang_thai'] ?? '') === 'het_han' ? 'selected' : '' ?>>Đã hết hạn</option>
                                <!-- <option value="da_huy" <?= ($_GET['trang_thai'] ?? '') === 'da_huy' ? 'selected' : '' ?>>Đã hủy bỏ</option> -->
                            </select>
                        </div>
                        
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th class="ps-3" style="width: 80px;">Mã hợp đồng</th>
                                    <th>Phòng</th>
                                    <th>Khách đại diện</th>
                                    <th>Thời gian thuê</th>
                                    <th class="text-end">Tiền thuê / Cọc</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-end pe-3" style="width: 140px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($danh_sach)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa fa-folder-open d-block fs-3 mb-2 opacity-50"></i>
                                        Không tìm thấy bất kỳ dữ liệu hợp đồng nào thỏa mãn bộ lọc.
                                    </td>
                                </tr>
                                <?php else: foreach ($danh_sach as $hd): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">#<?= h($hd['id']) ?></td>
                                    <td><span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 fs-6"> <?= h($hd['ten_phong']) ?></span></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= h($hd['ho_ten'] ?? 'Chưa lập hồ sơ') ?></div>
                                        <small class="text-muted"><i class="fa fa-phone me-1"></i><?= h($hd['so_dien_thoai'] ?: '—') ?></small>
                                    </td>
                                    <td>
                                        <div class="text-dark small">Từ: <strong><?= date('d/m/Y', strtotime($hd['ngay_bat_dau'])) ?></strong></div>
                                        <div class="text-muted small">Đến: <strong><?= date('d/m/Y', strtotime($hd['ngay_ket_thuc'])) ?></strong></div>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold text-danger"><?= number_format($hd['gia_thue'], 0, ',', '.') ?>đ<span class="small fw-normal text-muted">/tháng</span></div>
                                        <small class="text-muted">Cọc: <?= number_format($hd['tien_coc'], 0, ',', '.') ?>đ</small>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($hd['trang_thai'] === 'hieu_luc'): ?>
                                            <span class="badge bg-success">Đang hiệu lực</span>
                                        <?php elseif ($hd['trang_thai'] === 'het_han'): ?>
                                            <span class="badge bg-secondary">Đã thanh lý (Hết hạn)</span>
                                     
                                        <?php else: ?>
                                            <span class="badge bg-light text-dark"><?= htmlspecialchars($hd['trang_thai']) ?></span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-end pe-3">
                                        <button class="btn btn-sm btn-light border text-primary" onclick="xem_chi_tiet(<?= $hd['id'] ?>)" title="Xem chi tiết"><i class="fa fa-eye"></i></button>

                                        <?php if ($hd['trang_thai'] === 'hieu_luc'): ?>
                                            <button class="btn btn-sm btn-light border text-warning" onclick="sua_hop_dong(<?= $hd['id'] ?>)" title="Chỉnh sửa"><i class="fa fa-edit"></i></button>
                                            <button class="btn btn-sm btn-light border text-danger" onclick="ket_thuc_hop_dong(<?= $hd['id'] ?>)" title="Kết thúc / Thanh lý"><i class="fa fa-handshake"></i></button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-light border text-muted" disabled title="Hợp đồng đã kết thúc"><i class="fa fa-lock"></i></button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="modalXemContract" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light border-bottom-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="fa fa-info-circle text-primary me-2"></i>Chi tiết thông tin hợp đồng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4" id="noidung_chi_tiet">
                    </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editContractModal" tabindex="-1" aria-labelledby="editContractModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white py-2">
                    <h5 class="modal-title fs-6 fw-bold" id="editContractModalLabel">
                        <i class="fa fa-edit me-1"></i> Chỉnh sửa thông tin hợp đồng 
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="editContractModalBody">
                    </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalThemContract" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg animate__animated animate__fadeIn">
            <form action="admin.php?controller=contract&action=store" method="POST">
                <div class="modal-header bg-dark text-white py-3">
                    <h5 class="modal-title fw-bold fs-6"><i class="fa fa-file-signature me-2 text-warning"></i>Lập hợp đồng thuê phòng mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-dark small py-4 px-4 bg-light-subtle">
                    <div class="row g-4">
                        
                        <div class="col-md-7 border-end pe-md-4">
                            <h6 class="text-primary text-uppercase small border-bottom pb-2 mb-3 fw-bold">
                                <i class="fa fa-info-circle me-2"></i>Thông tin văn bản & Khách thuê
                            </h6>
                            <div class="row g-3">
                           
                                
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold mb-1">Chọn phòng trọ *</label>
                                    <select name="phong_id" id="chon_phong_modal" class="form-select form-select-sm border-secondary-subtle" required>
                                        <option value="">-- Chọn phòng trống --</option>
                                        <?php if (!empty($phong_trong)): ?>
                                            <?php foreach ($phong_trong as $p): ?>
                                                <!-- Lưu trữ giá thuê vào thuộc tính data-gia -->
                                                <option value="<?= $p['id'] ?>" data-gia="<?= (int)$p['gia_thue'] ?>">
                                                    Phòng <?= htmlspecialchars($p['ten_phong']) ?> (Gốc: <?= number_format($p['gia_thue'], 0, ',', '.') ?>đ)
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold mb-1">Giới hạn số người</label>
                                    <input type="text" id="suc_chua_phong" class="form-control form-control-sm bg-light fw-bold border-secondary-subtle text-secondary" value="Chưa chọn phòng" readonly data-max="0">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-dark">Khách thuê (Đại diện) *</label>
                                    <select class="form-select form-select-sm" name="tai_khoan_id" id="khach_thue_modal" required>
                                        <option value="">-- Chọn khách thuê đại diện --</option>
                                        <?php if (!empty($danh_sach_user)): ?>
                                            <?php foreach ($danh_sach_user as $u): ?>
                                                <?php 
                                                    $id_user = (int)($u['id'] ?? 0);
                                                    $ten_tk  = !empty($u['ten_tk']) ? trim($u['ten_tk']) : '';
                                                    $ho_ten  = !empty($u['ho_ten']) ? trim($u['ho_ten']) : '';
                                                    $sdt     = !empty($u['so_dien_thoai']) ? trim($u['so_dien_thoai']) : '';

                                                    $hien_thi = !empty($ho_ten) ? h($ho_ten) : h($ten_tk);
                                                    if (!empty($ho_ten) && !empty($ten_tk) && $ho_ten !== $ten_tk) {
                                                        $hien_thi .= ' (' . h($ten_tk) . ')';
                                                    }
                                                    if (!empty($sdt)) {
                                                        $hien_thi .= ' - ' . h($sdt);
                                                    }
                                                ?>
                                                <option value="<?= $id_user ?>">
                                                    <?= $hien_thi ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold mb-1 text-secondary">Khách thuê ở cùng phòng (Thành viên ở ghép)</label>
                                    <select name="thanh_vien_ids[]" id="select_thanh_vien_ghep" class="form-select form-select-sm" multiple="multiple" data-placeholder="-- Chọn các tài khoản ở ghép cùng phòng --">
                                        <?php if (!empty($danh_sach_user)): ?>
                                        <?php foreach ($danh_sach_user as $u): ?>
                                            <?php 
                                                $id_user = (int)($u['id'] ?? 0);
                                                $ten_tk  = !empty($u['ten_tk']) ? trim($u['ten_tk']) : '';
                                                $ho_ten  = !empty($u['ho_ten']) ? trim($u['ho_ten']) : '';
                                                $sdt     = !empty($u['so_dien_thoai']) ? trim($u['so_dien_thoai']) : '';

                                                // Định dạng chuỗi hiển thị thông minh
                                                $hien_thi = !empty($ho_ten) ? h($ho_ten) : h($ten_tk);
                                                if (!empty($ho_ten) && !empty($ten_tk) && $ho_ten !== $ten_tk) {
                                                    $hien_thi .= ' (' . h($ten_tk) . ')';
                                                }
                                                if (!empty($sdt)) {
                                                    $hien_thi .= ' - ' . h($sdt);
                                                }
                                            ?>
                                            <option value="<?= $id_user ?>">
                                                <?= $hien_thi ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    </select>
                                    <div id="thong_bao_so_luong" class="text-primary fw-bold mt-1" style="font-size: 11px;">Tổng số người đăng ký ở: 0 khách thuê</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold mb-1">Giá thuê áp dụng (VND) *</label>
                                    <input type="number" name="gia_thue" id="gia_thue_modal" class="form-control form-control-sm text-end fw-bold text-danger border-secondary-subtle" placeholder="0" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold mb-1">Tiền cọc giữ chỗ (VND) *</label>
                                    <input type="number" name="tien_coc" class="form-control form-control-sm text-end fw-bold text-success border-secondary-subtle" value="0" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold mb-1">Ngày bắt đầu thuê *</label>
                                    <input type="date" name="ngay_bat_dau" class="form-control form-control-sm border-secondary-subtle" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold mb-1">Ngày hết hạn hợp đồng *</label>
                                    <input type="date" name="ngay_ket_thuc" class="form-control form-control-sm border-secondary-subtle" value="<?= date('Y-m-d', strtotime('+6 months')) ?>" required>
                                </div>

                                <div class="col-md-12 mt-2">
                                    <h6 class="text-warning text-uppercase small border-bottom pb-2 mb-2 fw-bold">
                                        <i class="fa fa-tachometer-alt me-2"></i>Chỉ số Điện / Nước ban đầu khi bàn giao
                                    </h6>
                                    <div class="row g-2 bg-light p-2 rounded border">
                                        <div class="col-6">
                                            <label class="form-label fw-bold mb-1 text-dark" style="font-size:11px;"><i class="fa fa-bolt text-warning me-1"></i>Chỉ số điện đầu *</label>
                                            <input type="number" name="chi_so_dien_dau" class="form-control form-control-sm fw-bold text-center" value="0" min="0" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-bold mb-1 text-dark" style="font-size:11px;"><i class="fa fa-tint text-primary me-1"></i>Chỉ số nước đầu *</label>
                                            <input type="number" name="chi_so_nuoc_dau" class="form-control form-control-sm fw-bold text-center" value="0" min="0" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-12 mt-2">
                                    <label class="form-label fw-bold mb-1">Điều khoản hợp đồng & Thỏa thuận bổ sung</label>
                                    <textarea name="dieu_khoan" class="form-control form-control-sm" rows="3" placeholder="Nhập các điều khoản ràng buộc riêng nếu có..."></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-5 ps-md-4">
                            <h6 class="text-primary text-uppercase small border-bottom pb-2 mb-3 fw-bold">
                                <i class="fa fa-concierge-bell me-2"></i>Dịch vụ đăng ký kèm theo
                            </h6>
                            <p class="text-muted mb-2" style="font-size: 11px;">Tích chọn các dịch vụ sẽ áp dụng tính tiền cho phòng trọ này:</p>
                            
                            <div class="border rounded bg-white p-3 shadow-sm" style="max-height: 440px; overflow-y: auto; border-color: #dee2e6!important;">
                                <?php if (empty($tat_ca_dich_vu)): ?>
                                    <p class="text-muted text-center my-3">Chưa có dữ liệu danh mục dịch vụ.</p>
                                <?php else: foreach ($tat_ca_dich_vu as $dv): ?>
                                    <div class="form-check d-flex align-items-center mb-2 pb-2 border-bottom last-border-0">
                                        <input class="form-check-input mt-0 me-2" type="checkbox" name="dich_vu_ids[]" value="<?= $dv['id'] ?>" id="dv_<?= $dv['id'] ?>" checked>
                                        <label class="form-check-input-label d-flex justify-content-between w-100 ps-1 cursor-pointer" for="dv_<?= $dv['id'] ?>">
                                            <span class="fw-bold text-dark" style="font-size:12px;"><?= h($dv['ten_dich_vu']) ?></span>
                                            <span class="text-danger fw-bold" style="font-size:12px;"><?= number_format($dv['don_gia'], 0, ',', '.') ?>đ<small class="text-muted fw-normal">/<?= h($dv['don_vi']) ?></small></span>
                                        </label>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3 fw-semibold" data-bs-dismiss="modal">Đóng lại</button>
                    <button type="submit" id="btnKichHoat" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm"> Lập hợp đồng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    
    
<script>
function xem_chi_tiet(id) {
    document.getElementById('noidung_chi_tiet').innerHTML = '<div class="text-center py-4 text-secondary"><i class="fa fa-circle-notch fa-spin fs-4 me-2"></i>Đang lập báo cáo chi tiết...</div>';
    new bootstrap.Modal(document.getElementById('modalXemContract')).show();
    fetch('admin.php?controller=contract&action=detail&id=' + id)
        .then(res => res.text()).then(html => { document.getElementById('noidung_chi_tiet').innerHTML = html; });
}

function sua_hop_dong(id) {
    $('#editContractModalBody').html('<div class="text-center p-4"><div class="spinner-border text-primary spinner-border-sm" role="status"></div> Đang tải biểu mẫu chỉnh sửa...</div>');
    $('#editContractModal').modal('show');

    $.ajax({
        url: 'admin.php?controller=contract&action=edit',
        type: 'GET',
        data: { id: id },
        dataType: 'html', 
        success: function(response) {
            if(response.trim() == "") {
                $('#editContractModalBody').html('<div class="alert alert-warning text-center p-2 small">Biểu mẫu trả về trống rỗng. Vui lòng kiểm tra lại ID hợp đồng!</div>');
            } else {
                $('#editContractModalBody').html(response);
            }
        },
        error: function(xhr, status, error) {
            $('#editContractModalBody').html('<div class="alert alert-danger p-2 small"><b>Lỗi kết nối:</b> ' + error + '<br>Nội dung: ' + xhr.responseText + '</div>');
        }
    });
}

function ket_thuc_hop_dong(id) {
    Swal.fire({
        title: 'Xác nhận kết thúc?',
        text: "Bạn có chắc chắn muốn thanh lý và kết thúc hợp đồng này? Phòng trọ sẽ được chuyển về trạng thái trống.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Đồng ý, kết thúc!',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'admin.php?controller=contract&action=terminate&id=' + id;
        }
    })
}

const sucChuaCacPhong = {
    <?php if(!empty($phong_trong)): foreach ($phong_trong as $p): ?>
        "<?= $p['id'] ?>": <?= (int)($p['so_nguoi_toi_da'] ?? 2) ?>,
    <?php endforeach; endif; ?>
};

function cap_nhat_so_luong_khach() {
    const nguoiDaiDien = $('#khach_thue_modal').val();
    const thanhVienGhep = $('#select_thanh_vien_ghep').val() || [];
    
    let tapHopNguoi = [...thanhVienGhep];
    if (nguoiDaiDien && !tapHopNguoi.includes(nguoiDaiDien)) {
        tapHopNguoi.push(nguoiDaiDien);
    }
    
    tapHopNguoi = tapHopNguoi.filter(id => id !== "" && id !== null);

    let tongSoNguoi = tapHopNguoi.length;

    $('#thong_bao_so_luong').text('Tổng số người đăng ký ở: ' + tongSoNguoi + ' khách thuê');
    
    const maxNguoi = parseInt(document.getElementById('suc_chua_phong').dataset.max) || 0;
    
    if (maxNguoi > 0 && tongSoNguoi > maxNguoi) {
        $('#thong_bao_so_luong').removeClass('text-primary').addClass('text-danger fw-bold')
            .append(' (Vượt quá số người tối đa cho phép!)');
    } else {
        $('#thong_bao_so_luong').removeClass('text-danger').addClass('text-primary fw-bold');
    }
}

$(document).ready(function() {
    // 1. Kích hoạt select2 cho phần thành viên ở ghép
    if ($('#select_thanh_vien_ghep').length) {
        $('#select_thanh_vien_ghep').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $('#select_thanh_vien_ghep').data('placeholder'),
            closeOnSelect: false,
            allowClear: true
        }).on('change', function() {
            cap_nhat_so_luong_khach();
        });
    }

    function loc_bo_dai_dien() {
        const idDaiDien = $('#khach_thue_modal').val();
        const idCu      = $('#khach_thue_modal').data('id-cu') || null;

        if (idCu) {
            $('#select_thanh_vien_ghep option[value="' + idCu + '"]').show();
        }

        if (idDaiDien) {
            const $opt = $('#select_thanh_vien_ghep option[value="' + idDaiDien + '"]');
            $opt.hide();
            let vals = $('#select_thanh_vien_ghep').val() || [];
            vals = vals.filter(v => v !== idDaiDien);
            $('#select_thanh_vien_ghep').val(vals).trigger('change');
        }

        $('#khach_thue_modal').data('id-cu', idDaiDien);
        cap_nhat_so_luong_khach();
    }

    $('#khach_thue_modal').on('change', function() {
        loc_bo_dai_dien();
    });

    $('#modalThemContract').on('shown.bs.modal', function() {
        loc_bo_dai_dien();
    });

    const selectPhongModal = document.getElementById('chon_phong_modal');
    if (selectPhongModal) {
        selectPhongModal.addEventListener('change', function() {
            const roomId = this.value;
            const inputSucChua = document.getElementById('suc_chua_phong');
            const inputGiaThue = document.getElementById('gia_thue_modal'); 
            
            if (roomId) {
                const optionChon = this.options[this.selectedIndex];
                const giaThuePhong = optionChon.getAttribute('data-gia');
                if (inputGiaThue && giaThuePhong) {
                    inputGiaThue.value = parseInt(giaThuePhong);
                }

                if (sucChuaCacPhong && typeof sucChuaCacPhong[roomId] !== 'undefined') {
                    inputSucChua.value = "Tối đa " + sucChuaCacPhong[roomId] + " người";
                    inputSucChua.dataset.max = sucChuaCacPhong[roomId];
                } else {
                    inputSucChua.value = "Tối đa 2 người";
                    inputSucChua.dataset.max = 2;
                }
            } else {
                if (inputSucChua) {
                    inputSucChua.value = "Chưa chọn phòng";
                    inputSucChua.dataset.max = 0;
                }
                if (inputGiaThue) inputGiaThue.value = "";
            }
            cap_nhat_so_luong_khach();
        });
    }

    $('#modalThemContract form').on('submit', function(e) {
        const nguoiDaiDien = $('#khach_thue_modal').val();
        const thanhVienGhep = $('#select_thanh_vien_ghep').val() || [];
        
        let tapHopNguoi = [...thanhVienGhep];
        if (nguoiDaiDien && !tapHopNguoi.includes(nguoiDaiDien)) {
            tapHopNguoi.push(nguoiDaiDien);
        }
        tapHopNguoi = tapHopNguoi.filter(id => id !== "" && id !== null);
        let tongSoNguoi = tapHopNguoi.length;
        
        const maxNguoi = parseInt(document.getElementById('suc_chua_phong').dataset.max) || 0;
        const selectPhong = document.getElementById('chon_phong_modal').value;

        if (selectPhong && tongSoNguoi > maxNguoi) {
            e.preventDefault(); 
            Swal.fire({
                icon: 'error',
                title: 'Quá số người quy định!',
                text: 'Phòng này chỉ cho phép tối đa ' + maxNguoi + ' người ở. Hiện tại hệ thống ghi nhận ' + tongSoNguoi + ' người đăng ký.',
                confirmButtonColor: '#e74c3c'
            });
            return false;
        }

        const inputTienCoc = $(this).find('input[name="tien_coc"]');
        const inputGiaThue = $('#gia_thue_modal');
        
        if (inputTienCoc.length && inputGiaThue.length) {
            const tienCoc = parseFloat(inputTienCoc.val()) || 0;
            const giaThue = parseFloat(inputGiaThue.val()) || 0;

            if (tienCoc > giaThue) {
                e.preventDefault(); 
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi tiền đặt cọc!',
                    text: 'Số tiền đặt cọc (' + tienCoc.toLocaleString('vi-VN') + 'đ) không được vượt quá số tiền thuê của phòng (' + giaThue.toLocaleString('vi-VN') + 'đ).',
                    confirmButtonColor: '#e74c3c'
                });
                return false;
            }
        }
    });
});
</script>
</body>
</html>