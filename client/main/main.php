<style>
.sidebar .nav-link:hover{background-color:#2c3e50;color:#ffffff;border-radius:4px;}
.sidebar .nav-link.active{background-color:#3498db;color:#ffffff;font-weight:bold;border-radius:4px;}
</style>

<link rel="stylesheet" href="/QLPHONGTRO/public/assets/css/responsive.css">
<script>
(function () {
  if (!document.querySelector('meta[name="viewport"]')) {
    var meta = document.createElement('meta');
    meta.name = 'viewport';
    meta.content = 'width=device-width, initial-scale=1.0';
    document.head.appendChild(meta);
  }
})();
</script>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="appSidebar">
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
        <div class="d-flex align-items-center gap-2">
            <button class="btn-mobile-toggle" id="btnSidebarToggle" type="button" aria-label="Mở menu">
                <i class="fa fa-bars"></i>
            </button>
            <h5 class="mb-0">Xin chào, <?= $_SESSION['user_name'] ?? 'Khách hàng' ?></h5>
        </div>
        <button class="btn btn-danger btn-sm" onclick="window.location.href='admin.php?controller=auth&action=logout'">
            <i class="fa fa-sign-out-alt"></i> Đăng xuất
        </button>
    </div>

<script>
(function(){
    var navLinks = document.querySelectorAll('.sidebar .nav-link');
    var currentUrl = window.location.href;
    navLinks.forEach(function(link){
        if (currentUrl.includes(link.getAttribute('href'))) link.classList.add('active');
    });

    var btn = document.getElementById('btnSidebarToggle');
    var sidebar = document.getElementById('appSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    function closeSidebar(){ sidebar.classList.remove('show'); overlay.classList.remove('show'); }
    if (btn && sidebar && overlay) {
        btn.addEventListener('click', function(){
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
        overlay.addEventListener('click', closeSidebar);
        navLinks.forEach(function(a){ a.addEventListener('click', closeSidebar); });
    }

    document.querySelectorAll('table.table').forEach(function(table){
        if (!table.closest('.table-responsive')) {
            var wrapper = document.createElement('div');
            wrapper.className = 'table-responsive';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        }
    });
})();
</script>
