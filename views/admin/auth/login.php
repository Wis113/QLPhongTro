<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng nhập – iROOM</title>
<link rel="stylesheet" href="/QLPHONGTRO/public/assets/css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="card">
  <div class="title">Xin chào 👋</div>

  <div class="tabs">
    <div class="tab active" onclick="chuyen_tab('login')">Đăng nhập</div>
    <div class="tab" onclick="chuyen_tab('register')">Đăng ký</div>
  </div>

  <div class="form active" id="login">
    <div class="input-group">
      <i class="fa-solid fa-user"></i>
      <input type="email" id="l-email" placeholder="Email">
    </div>
    <div class="input-group">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="l-pass" placeholder="Mật khẩu">
    </div>
    <button onclick="xu_ly_dang_nhap()">Đăng nhập</button>
    <div class="switch">Chưa có tài khoản? <a onclick="chuyen_tab('register')">Đăng ký</a></div>
  </div>

  <div class="form" id="register">
    <div class="input-group">
      <i class="fa-solid fa-user"></i>
      <input type="text" id="r-name" placeholder="Họ và tên">
    </div>
    <div class="input-group">
      <i class="fa-solid fa-phone"></i>
      <input type="tel" id="r-phone" placeholder="Số điện thoại">
    </div>
    <div class="input-group">
      <i class="fa-solid fa-envelope"></i>
      <input type="email" id="r-email" placeholder="Email">
    </div>
    <div class="input-group">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="r-pass" placeholder="Mật khẩu">
    </div>
    <div class="input-group">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="r-pass2" placeholder="Xác nhận mật khẩu">
    </div>
    <button onclick="xu_ly_dang_ky()">Đăng ký</button>
    <div class="switch">Đã có tài khoản? <a onclick="chuyen_tab('login')">Đăng nhập</a></div>
  </div>
</div>

<script>
function chuyen_tab(tab) {
    document.querySelectorAll('.tab').forEach((t, i) =>
        t.classList.toggle('active', (tab === 'login' ? 0 : 1) === i)
    );
    document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));
    document.getElementById(tab).classList.add('active');
}

function gui_json(url, du_lieu) {
    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(du_lieu),
    })
    .then(r => r.json().catch(() => ({})).then(body => ({ ok: r.ok, body })))
    .then(({ ok, body }) => {
        if (!ok || !body.success) throw new Error(body.message || 'Có lỗi xảy ra.');
        return body;
    });
}

function xu_ly_dang_nhap() {
    const email = document.getElementById('l-email').value.trim();
    const password = document.getElementById('l-pass').value;

    if (!email || !password) {
        alert('Vui lòng nhập đầy đủ thông tin.');
        return;
    }

    gui_json('admin.php?controller=auth&action=login', { login: email, password })
        .then(r => {
            if (r.yeu_cau_nhap_thong_tin) {
                Mở_Modal_Nhap_Thong_Tin_Bat_Buoc();
            } else {
                window.location.href = r.redirect || 'admin.php?controller=home&action=index';
            }
        })
        .catch(e => alert(e.message));
}

function xu_ly_dang_ky() {
    const full_name       = document.getElementById('r-name').value.trim();
    const phone           = document.getElementById('r-phone').value.trim();
    const email           = document.getElementById('r-email').value.trim();
    const password        = document.getElementById('r-pass').value;
    const confirmPassword = document.getElementById('r-pass2').value;

    if (!full_name || !phone || !email || !password || !confirmPassword) {
        alert('Vui lòng nhập đầy đủ thông tin.');
        return;
    }
    if (!/^[0-9]{9,11}$/.test(phone)) {
        alert('Số điện thoại không hợp lệ.');
        return;
    }
    if (password !== confirmPassword) {
        alert('Mật khẩu xác nhận không khớp.');
        return;
    }

  gui_json('/QLPHONGTRO/admin.php?controller=auth&action=register', { full_name, phone, email, password, confirmPassword })
        .then(r => {
            alert(r.message || 'Đăng ký thành công.');
            chuyen_tab('login');
            document.getElementById('l-email').value = email;
            document.getElementById('l-pass').value  = '';
        })
        .catch(e => alert(e.message));
}
</script>
<?php include __DIR__ . '/info.php'; ?>
</body>
</html>
