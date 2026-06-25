

<?php

if ($room) {
    ?>
    <style>
        .description-box {
            background-color: #f8f9fa; 
            border: 1px solid #e9ecef; 
            border-left: 4px solid #007bff; 
            border-radius: 8px; 
            padding: 15px 20px;
            min-height: 100px;
        }
        
        .section-title-custom {
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            display: block;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
        }
    </style>

    <div class="row">
        <div class="col-md-6 border-end">
            <h6 class="fw-bold mb-3"><i class="fa fa-image me-2"></i>Hình ảnh phòng</h6>
            <div class="row g-2"> 
                <?php 
                if (!empty($room['anh_phong'])):
                  
                    $mang_anh = explode(',', $room['anh_phong']); 
                    
                    foreach ($mang_anh as $index => $ten_anh): 
                        $class_col = (count($mang_anh) == 1) ? "col-12" : "col-6";
                    ?>
                        <div class="<?php echo $class_col; ?>">
                            <img src="public/assets/images/<?php echo trim($ten_anh); ?>" 
                                 class="img-fluid rounded shadow-sm w-100" 
                                 style="height: 205px; object-fit: cover; cursor: pointer;"
                                 onclick="window.open(this.src)">
                        </div>
                    <?php 
                    endforeach; 
                else:
                    echo "<div class='col-12 text-muted'><i>Chưa có hình ảnh phòng.</i></div>";
                endif;
                ?>
            </div>
        </div>

        <div class="col-md-6">
            <h6 class="fw-bold mb-3"><i class="fa fa-map-marker-alt me-2"></i>Thông tin cơ bản</h6>
            
            <div class="row g-3">
                <div class="col-6">
                    <small class="text-muted d-block">Số phòng:</small>
                    <span class="fw-bold"><?php echo htmlspecialchars($room['ten_phong']); ?></span>
                </div>

                <div class="col-6">
                    <small class="text-muted d-block">Tầng:</small>
                    <span><?php echo htmlspecialchars($room['tang']); ?></span>
                </div>

                <div class="col-6">
                    <small class="text-muted d-block">Trạng thái:</small>
                    <?php if(strcasecmp($room['trang_thai'], 'trong') == 0): ?>
                        <span class="badge bg-success-subtle text-success border border-success px-3">TRỐNG</span>
                    <?php else: ?>
                        <span class="badge bg-primary-subtle text-primary border border-primary px-3">ĐANG THUÊ</span>
                    <?php endif; ?>
                </div>

                <div class="col-6">
                    <small class="text-muted d-block">Giá phòng:</small>
                    <span class="text-primary fw-bold">
                        <?php echo number_format($room['gia_thue'], 0, ',', '.'); ?> VNĐ/tháng
                    </span>
                </div>

                <div class="col-6">
                    <small class="text-muted d-block">Diện tích:</small>
                    <span><?php echo number_format($room['dien_tich'], 1, ',', '.'); ?> m²</span>
                </div>

                <div class="col-6">
                    <small class="text-muted d-block">Số người tối đa:</small>
                    <span class="fw-bold"><?php echo htmlspecialchars($room['so_nguoi_toi_da']); ?> người</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h6 class="section-title-custom"><i class="fa fa-info-circle me-2"></i>Mô tả</h6>
        <div class="description-box">
            <p class="mt-0 mb-0 text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                <?php 
                    if (!empty($room['mo_ta'])) {
                        echo nl2br(htmlspecialchars($room['mo_ta'])); 
                    } else {
                        echo "<i>Hiện chưa có mô tả chi tiết cho phòng này.</i>";
                    }
                ?>
            </p>
        </div>
    </div>

    <div class="mt-4">
        <h6 class="section-title-custom">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-seam me-2 text-secondary" viewBox="0 0 16 16" style="margin-top: -3px;">
                <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2l-2.218-.887zm2.404 1.426L4.43 4.938 8 6.366l3.57-1.428-3.57-1.427zm-.012 4.835L14.43 5.4 8 3.572V14.5l6.43-2.572V6.434l-3.852 1.54zM7.5 14.5V3.573L1.07 5.4v5.528l6.43 2.572z"/>
            </svg> 
            Thiết bị trong phòng
        </h6>
        
        <div class="row row-cols-1 row-cols-sm-3 g-3">
            <?php 
            $danh_sach_tb_phong = $thiet_bi_phong ?? [];
            
            if (!empty($danh_sach_tb_phong)):
                foreach ($danh_sach_tb_phong as $tb):
                    $ten_tb = htmlspecialchars($tb['ten_thiet_bi']);
                    $so_luong = intval($tb['so_luong']);
                    $tinh_trang = htmlspecialchars($tb['tinh_trang']);
                    
                    $color_status = ($tinh_trang === 'Cũ') ? 'text-warning' : 'text-success';
            ?>
                <div class="col">
                    <div class="p-3 border rounded shadow-sm bg-light h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="fw-bold text-dark" style="font-size: 0.95rem;"><?php echo $ten_tb; ?></span>
                            <span class="small <?php echo $color_status; ?> d-flex align-items-center fw-semibold" style="font-size: 0.85rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" class="bi bi-check2-circle me-1" viewBox="0 0 16 16">
                                  <path d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0z"/>
                                  <path d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l7-7z"/>
                                </svg>
                                <?php echo $tinh_trang; ?>
                            </span>
                        </div>
                        <div class="text-secondary small" style="font-size: 0.85rem;">
                            Số lượng: <strong class="text-dark"><?php echo $so_luong; ?></strong>
                        </div>
                    </div>
                </div>
            <?php 
                endforeach;
            else: 
            ?>
                <div class="col-12 w-100">
                    <div class="p-3 bg-light rounded text-center text-muted">
                        <i class="fa fa-info-circle me-1"></i> Phòng này hiện tại chưa có thiết bị nào.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
} else {
    echo "<div class='alert alert-danger'>Không tìm thấy thông tin phòng!</div>";
}
?>