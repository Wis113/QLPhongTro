 <style>
.sidebar .nav-link:hover {
    background-color: #2c3e50; 
    color: #ffffff; 
    border-radius: 4px;
}

.sidebar .nav-link.active {
    background-color: #3498db; 
    color: #ffffff; 
    font-weight: bold;
    border-radius: 4px;
}

    </style>
 
 <div class="sidebar">
     <div class="p-3 text-center border-bottom">
         <h4>Nhà Trọ</h4>
     </div>
   <nav class="nav flex-column">
    <a class="nav-link" href="admin.php?controller=home">
        <i class="fa fa-home me-2"></i> Trang chủ
    </a>
  
    <a class="nav-link" href="admin.php?controller=report&action=list">
        <i class="fa fa-wrench me-2"></i> Báo cáo sự cố
    </a>
</nav>
 </div>

 <div class="main-content">
     <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
         <h5 class="mb-0">Xin chào, <?= $_SESSION['user_name'] ?? 'Khách hàng' ?></h5>
     <button class="btn btn-danger btn-sm" onclick="window.location.href='admin.php?controller=auth&action=logout'">
    <i class="fa fa-sign-out-alt"></i> Đăng xuất
</button>
     </div>
  <script>
    // Lấy tất cả các đường dẫn trong sidebar
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    const currentUrl = window.location.href;

    navLinks.forEach(link => {
        // So sánh URL hiện tại với thuộc tính href của từng link
        if (currentUrl.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });
</script>