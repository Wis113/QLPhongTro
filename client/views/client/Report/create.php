
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
    </style>
</head>
     <?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/client/main/main.php';?>
<body>
    <div class="container-fluid py-4">
 <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Tạo yêu cầu báo hỏng mới</h3>
    <a href="admin.php?controller=report&action=list" class="btn btn-secondary px-4 shadow-sm">
        <i class="fa fa-arrow-left me-2"></i> Quay lại danh sách
    </a>
</div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="admin.php?controller=report&action=submit" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Tiêu đề sự cố</label>
                        <input type="text" name="tieu_de" class="form-control" placeholder="Ví dụ: Vòi nước bị rò rỉ" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Loại sự cố</label>
                      <select name="loai_su_co" class="form-select" required>
    <option value="">-- Chọn loại lỗi --</option>
    <option value="dien/chay_no">Điện/Cháy nổ</option>
    <option value="nuoc">Nước</option>
    <option value="dien_lanh">Điện lạnh</option>
    <option value="thiet_bi_ve_sinh">Thiết bị vệ sinh</option>
    <option value="internet">Internet</option>
    <option value="noi_that">Nội thất</option>
    <option value="khac">Khác</option>
</select>
                    </div>

         <div class="col-12">
    <label class="form-label fw-bold">Ảnh minh chứng (Tối đa 5 ảnh)</label>
    <input type="file" name="hinh_anh[]" id="fileInput" class="form-control" accept="image/*" multiple>
    <div id="previewContainer" class="d-flex flex-wrap gap-2 mt-3"></div>
</div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Mô tả chi tiết</label>
                        <textarea name="mo_ta" class="form-control" rows="5" placeholder="Mô tả cụ thể tình trạng hỏng hóc..." required></textarea>
                    </div>

                    <div class="col-12 text-end mt-4">
                 
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fa fa-paper-plane me-2"></i> Gửi yêu cầu
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div></body>

<script>
let fileList = []; // Mảng tạm lưu trữ đối tượng File

document.getElementById('fileInput').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    // Thêm file mới vào mảng (giới hạn 5 ảnh)
    files.forEach(file => {
        if (fileList.length < 5) {
            fileList.push(file);
        }
    });

    renderPreviews();
});

function renderPreviews() {
    const container = document.getElementById('previewContainer');
    const input = document.getElementById('fileInput');
    container.innerHTML = ''; // Làm sạch giao diện

    // Tạo đối tượng DataTransfer mới mỗi khi render
    const dt = new DataTransfer();

    fileList.forEach((file, index) => {
        dt.items.add(file); // Thêm file vào object để gửi đi

        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'position-relative';
            div.style.width = '100px';
            div.style.height = '100px';
            div.innerHTML = `
                <img src="${e.target.result}" class="w-100 h-100 object-fit-cover border rounded">
                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0" 
                        style="width: 20px; height: 20px; font-size: 12px;">×</button>
            `;

            // Sự kiện xóa
            div.querySelector('button').onclick = function() {
                fileList.splice(index, 1); // Xóa khỏi mảng tạm
                renderPreviews(); // Gọi lại hàm để vẽ lại giao diện và cập nhật input
            };
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });

    input.files = dt.files;
}
</script>