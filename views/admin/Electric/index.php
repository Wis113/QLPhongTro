

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉ số điện - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.vi.min.js"></script>
    <style>
        body { background-color: #f4f7f6; font-size: 14px; }
        .sidebar { width: 240px; height: 100vh; background: #2c3e50; position: fixed; color: white; }
        .sidebar .nav-link { color: #bdc3c7; padding: 12px 20px; border-bottom: 1px solid #34495e; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #3498db; color: white; }
        .main-content { margin-left: 240px; padding: 20px; }
        
        .card { 
            border: none; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03), 0 1px 3px rgba(0, 0, 0, 0.02) !important; 
            border-radius: 10px; 
        }
        
        .title-icon { color: #0d6efd; }
    </style>
</head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php';?>
<body>

     <div class="card mb-3">
    <div class="card-body">
                <?php if (isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fa fa-info-circle me-2"></i><?= $_SESSION['thong_bao']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['thong_bao']); ?>
<?php endif; ?>
        <form action="admin.php" method="GET" class="row g-3">
            <input type="hidden" name="controller" value="electric">
            <input type="hidden" name="action" value="index">
            
      <div class="col-md-3">
    <label class="form-label fw-bold">Tháng/Năm</label>
    <input type="text" id="thang_nam_picker" name="thang_nam" class="form-control" 
           value="<?= $_GET['thang_nam'] ?? date('m/Y') ?>" 
           readonly style="background-color: white; cursor: pointer;">
</div>
        
         <div class="col-md-3">
    <label class="form-label fw-bold">Tên phòng</label>
    <input type="text" id="filter_ten_phong" name="ten_phong" class="form-control" 
           placeholder="Nhập tên phòng..." 
           value="<?= htmlspecialchars($_GET['ten_phong'] ?? '') ?>">
</div>
    
         
        </form>
    </div>
</div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h5 class="m-0 font-weight-bold text-primary"><i class="fa fa-bolt title-icon me-2"></i>Chỉ số điện </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <thead class="table-light">
    <tr>
        <th class="text-center">STT</th>
        <th class="text-center">Thời gian</th> <th class="text-center">Phòng</th>
        <th class="text-center">Chỉ số điện cũ</th>
        <th class="text-center">Chỉ số điện mới</th>
        <th class="text-center">Sử dụng</th>
        <th class="text-center">Hành động</th>
    </tr>
</thead>
                  <tbody>
  <?php foreach ($danh_sach as $index => $item): ?>
 
    <form action="admin.php?controller=electric&action=updateElectric" method="POST">
        <tr>
            <td class="text-center"><?= $index + 1 ?></td>
            <td class="text-center"><?= $thang . '/' . $nam ?></td>
            <td class="text-center"><?= $item['ten_phong'] ?></td>
         <td class="text-center">
    <input type="hidden" name="id" value="<?= $item['hoa_don_id'] ?? '' ?>"> 
    <input type="hidden" name="hop_dong_id" value="<?= $item['hop_dong_id'] ?? '' ?>">
    <input type="hidden" name="thang" value="<?= $thang ?>">
    <input type="hidden" name="nam" value="<?= $nam ?>">
    
    <?php 
    $so_cu = !empty($item['chi_so_dien_cu_hien_thi']) ? $item['chi_so_dien_cu_hien_thi'] : ($item['chi_so_dien_dau_ky'] ?? 0);
    ?>
    
    <input type="number" name="chi_so_cu" class="form-control" 
           value="<?= $so_cu ?>" 
           readonly>
</td>
            <td class="text-center">
                <input type="number" name="chi_so_moi" class="form-control input-moi" 
                       value="<?= $item['chi_so_dien_moi'] ?? '' ?>" 
                       placeholder="0" required>
            </td>
            <td class="text-center font-weight-bold su-dung"></td>
            <td class="text-center">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-save"></i> Lưu
                </button>
            </td>
        </tr>
    </form>
<?php endforeach; ?>
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
  
  </div>
</div>
</body>
<script>
document.querySelectorAll('.input-moi').forEach(input => {
    input.addEventListener('input', function() {
        let row = this.closest('tr');
        let cu = parseFloat(row.querySelector('input[name="chi_so_cu"]').value) || 0;
        let moi = parseFloat(this.value) || 0;
        row.querySelector('.su-dung').innerText = moi - cu;
    });
});
document.querySelectorAll('.input-moi').forEach(input => {
    input.addEventListener('blur', function() { 
        let row = this.closest('tr');
        let cu = parseFloat(row.querySelector('input[name="chi_so_cu"]').value) || 0;
        let moi = parseFloat(this.value) || 0;
        
        if (moi < cu && moi !== 0) {
            alert("Cảnh báo: Chỉ số mới không được nhỏ hơn chỉ số cũ!");
            this.value = ''; 
            row.querySelector('.su-dung').innerText = 0;
        }
    });
});
</script>
<script>
$(document).ready(function(){
    $('#thang_nam_picker').datepicker({
        format: "mm/yyyy",      
        startView: "months",    
        minViewMode: "months", 
        autoclose: true,        
        language: 'vi'          
    }).on('changeDate', function(e) {
        $(this).closest('form').submit();
    });
});

</script>
<script>
$(document).ready(function(){
    <?php if (isset($_SESSION['thong_bao'])): ?>
        var toastEl = document.getElementById('successToast');
        var toast = new bootstrap.Toast(toastEl, {
            autohide: true, 
            delay: 3000     
        });
        
        toast.show();
        <?php unset($_SESSION['thong_bao']); ?>
    <?php endif; ?>
});
</script>
<script>
$(document).ready(function() {
    function tinhToanSuDung() {
        $('tbody tr').each(function() {
            let cu = parseFloat($(this).find('input[name="chi_so_cu"]').val()) || 0;
            let moi = parseFloat($(this).find('input[name="chi_so_moi"]').val()) || 0;
            
            if (moi > 0) {
                let ketQua = moi - cu;
                $(this).find('.su-dung').text(ketQua);
            }
        });
    }

    tinhToanSuDung();
});
</script>
<script>
$(document).ready(function() {
    $('#filter_ten_phong').on('keyup', function() {
        let value = $(this).val().toLowerCase(); 
        
        $("tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>
