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
        <h4>Quản lý nhà trọ</h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'dashboard') ? 'active' : '' ?>" href="admin.php?controller=dashboard">
            <i class="fa fa-home me-2"></i> Trang chủ
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'user') ? 'active' : '' ?>" href="admin.php?controller=user">
            <i class="fa fa-users me-2"></i> Quản lý tài khoản
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'tenant') ? 'active' : '' ?>" href="admin.php?controller=tenant">
            <i class="fa fa-id-card me-2"></i> Thông tin khách thuê
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'room') ? 'active' : '' ?>"
            data-bs-toggle="collapse" href="#roomMenu" role="button" aria-expanded="false">
            <i class="fa fa-door-open me-2"></i> Quản lý phòng <i class="fa fa-chevron-down ms-auto float-end"></i>
        </a>
        <div class="collapse <?= (isset($_GET['controller']) && $_GET['controller'] == 'room') ? 'show' : '' ?>" id="roomMenu">
            <nav class="nav flex-column ps-3">
                <a class="nav-link" href="admin.php?controller=room">Danh sách phòng</a>
                <a class="nav-link" href="admin.php?controller=room&action=deleted_list">Lịch sử xóa phòng</a>
            </nav>
        </div>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'equipment') ? 'active' : '' ?>" href="admin.php?controller=equipment">
            <i class="fa fa-couch me-2"></i> Quản lý thiết bị
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'contract') ? 'active' : '' ?>" href="admin.php?controller=contract">
            <i class="fa fa-file-contract me-2"></i> Hợp đồng
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'electric') ? 'active' : '' ?>" href="admin.php?controller=electric&action=index">
            <i class="fa fa-bolt me-2"></i> Chỉ số điện
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'water') ? 'active' : '' ?>" href="admin.php?controller=water&action=index">
            <i class="fa fa-tint me-2"></i> Chỉ số nước
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'invoice') ? 'active' : '' ?>"
            href="admin.php?controller=invoice&action=index">
            <i class="fa fa-receipt me-2"></i> Hóa đơn
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'payment') ? 'active' : '' ?>"
            href="admin.php?controller=payment&action=index">
            <i class="fa fa-money-bill-wave me-2"></i> Thanh toán
        </a>
        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'incident') ? 'active' : '' ?>"
            href="admin.php?controller=incident&action=index">
            <i class="fa fa-tools me-2"></i> Quản lý sự cố
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
        <div class="d-flex align-items-center gap-2">
            <button class="btn-mobile-toggle" id="btnSidebarToggle" type="button" aria-label="Mở menu">
                <i class="fa fa-bars"></i>
            </button>
            <h5 class="mb-0">Chào mừng, Admin</h5>
        </div>
        <button class="btn btn-danger btn-sm" onclick="window.location.href='admin.php?controller=auth&action=logout';">
            <i class="fa fa-sign-out-alt"></i> Đăng xuất
        </button>
    </div>

<script>
(function(){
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
        sidebar.querySelectorAll('a.nav-link').forEach(function(a){
            a.addEventListener('click', closeSidebar);
        });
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
