<?php
session_start();
require '../db.php'; // sửa đúng đường dẫn file kết nối

if (!isset($_SESSION['user_id'])) {
    header('Location: DangNhap.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT username, email, sdt, dia_chi FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $sdt, $dia_chi);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông Tin Cá Nhân</title>
    <link rel="stylesheet" href="../csstest2.css"> <!-- điều chỉnh nếu file css ở cùng cấp -->
    <style>
   html, body {
            height: 100%;
            background: linear-gradient(135deg, #e0f7fa, #e1bee7);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 420px;
            margin: 60px auto;
            padding: 35px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-container label {
            font-weight: 600;
            color: #555;
        }

        .form-container input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: border-color 0.3s;
        }

        .form-container input:focus {
            border-color: #007bff;
            outline: none;
        }

        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .form-container a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        .form-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Thông Tin Cá Nhân</h2>
        <?php
if (isset($_SESSION['success'])) {
    echo '<p style="color:green; text-align:center;">' . $_SESSION['success'] . '</p>';
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo '<p style="color:red; text-align:center;">' . $_SESSION['error'] . '</p>';
    unset($_SESSION['error']);
}
?>

        <form action="capnhat_thongtin.php" method="post">
            <label for="username">Tên đăng nhập:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="sdt">Số điện thoại:</label>
            <input type="text" name="sdt" value="<?php echo htmlspecialchars($sdt); ?>">

            <label for="dia_chi">Địa chỉ:</label>
            <input type="text" name="dia_chi" value="<?php echo htmlspecialchars($dia_chi); ?>">

            <button type="submit">Cập nhật</button>
        </form>
        <div style="text-align:center; margin-top: 20px;">
    <a href="../index.php">Quay về Trang Chính</a>
</div>

        <div style="text-align:center; margin-top:20px;">
            <a href="doimatkhau.php">Đổi mật khẩu</a>
        </div>
    </div>
</body>
</html>
