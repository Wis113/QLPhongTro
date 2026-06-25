<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f7f6;
        }
        .container {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 400px;
        }
        .icon {
            font-size: 60px;
            margin-bottom: 20px;
            display: block;
        }
        h2 { color: #27ae60; margin-bottom: 10px; }
        p { color: #555; line-height: 1.6; }
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: background 0.3s;
        }
        .btn:hover { background-color: #2980b9; }
    </style>
</head>
<body>

    <div class="container">
        <span class="icon">✅</span>
        <h2>Thanh toán thành công!</h2>
        <p>Cảm ơn bạn đã hoàn thành đóng tiền nhà.<br>Hệ thống đã ghi nhận giao dịch của bạn.</p>
        <a href="admin.php?controller=home&action=index" class="btn">Quay về trang chủ</a>
    </div>

</body>
</html>