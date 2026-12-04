<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Bạn không phải là admin nên không thể truy cập trang này.'); window.location.href='../index.php';</script>";
    exit();
}
include 'phanquyen.php';
if (!kiemTraQuyen('quanly_sanpham')) {
    echo "Bạn không có quyền vào chức năng này!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Quản Trị - Admin</title>
    <style>
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: white;
            text-align: center;
            padding-top: 100px;
        }
        .container {
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
            margin: auto;
            width: 60%;
            box-shadow: 0 0 30px cyan;
        }
        a {
            color: cyan;
            text-decoration: none;
            display: block;
            margin: 10px 0;
            font-size: 18px;
        }
        a:hover {
            text-decoration: underline;
            color: #00e5ff;
        }
    </style>
</head>
<body>
    <div class="container">
    <h1>Chào mừng, quản trị viên <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <h2>Trang quản trị hệ thống</h2>
    <a href="../index.php">Trang chủ</a> 
    <a href="users.php">🔧 Quản lý người dùng</a> 
    <a href="products.php">📦 Quản lý sản phẩm</a>
    <a href="donhang.php">Quản lý đơn hàng</a>
    <a href="logout.php">🚪 Đăng xuất</a>
</div>

</body>
</html>
