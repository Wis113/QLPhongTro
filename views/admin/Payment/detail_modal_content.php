<?php if (empty($danh_sach_thanh_toan)): ?>
    <div class="alert alert-warning text-center">Không có giao dịch nào cho hóa đơn này.</div>
<?php else: ?>
    <div class="row mb-3 p-2 bg-light border-start border-primary border-4 rounded">
        <div class="col-md-6">
            <small class="text-muted d-block">Khách hàng</small>
            <strong><?= htmlspecialchars($danh_sach_thanh_toan[0]['ten_nguoi_thue'] ?? 'N/A') ?></strong>
        </div>
        <div class="col-md-6">
            <small class="text-muted d-block">Phòng / Hóa đơn</small>
            <strong><?= $danh_sach_thanh_toan[0]['ten_phong'] ?></strong> - <span class="text-primary"><?= $danh_sach_thanh_toan[0]['ma_hd'] ?></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Ngày thanh toán</th>
                    <th>Số tiền</th>
                    <th>Phương thức</th>
                    <th>Chi tiết</th>
                    <th>Biên lai</th>
                </tr>
            </thead>
            <tbody>
                <?php $tong_da_dong = 0; ?>
                <?php foreach ($danh_sach_thanh_toan as $tt): ?>
                <?php $tong_da_dong += $tt['so_tien']; ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($tt['ngay_thanh_toan'])) ?></td>
                    <td class="text-success fw-bold"><?= number_format($tt['so_tien']) ?>đ</td>
                    <td>
                        <span class="badge <?= ($tt['phuong_thuc'] == 'tien_mat') ? 'bg-dark' : 'bg-primary' ?>">
                            <?= ($tt['phuong_thuc'] == 'tien_mat') ? 'Tiền mặt' : 'Chuyển khoản' ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($tt['phuong_thuc'] == 'chuyen_khoan'): ?>
                            <small class="text-muted"><?= $tt['ngan_hang'] ?? 'N/A' ?> | <?= $tt['ma_giao_dich'] ?? 'N/A' ?></small>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                        <?php if(!empty($tt['ghi_chu'])): ?>
                            <br><small class="text-info fst-italic">"<?= htmlspecialchars($tt['ghi_chu']) ?>"</small>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if (!empty($tt['anh_bien_lai'])): ?>
                            <a href="<?= $tt['anh_bien_lai'] ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-image"></i>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="1" class="text-end fw-bold">Tổng đã thu:</td>
                    <td colspan="4" class="text-danger fw-bold fs-6"><?= number_format($tong_da_dong) ?>đ</td>
                </tr>
            </tfoot>
        </table>
    </div>
<?php endif; ?>