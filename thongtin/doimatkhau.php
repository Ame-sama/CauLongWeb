<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: DangNhap.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đổi Mật Khẩu</title>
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
        <h2>Đổi Mật Khẩu</h2>

        <?php
        if (isset($_SESSION['success'])) {
            echo '<p class="message" style="color: green;">' . $_SESSION['success'] . '</p>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<p class="message" style="color: red;">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="xu_ly_doi_mat_khau.php" method="post">
            <label for="current_password">Mật khẩu hiện tại:</label>
            <input type="password" name="current_password" required>

            <label for="new_password">Mật khẩu mới:</label>
            <input type="password" name="new_password" required>

            <label for="confirm_password">Xác nhận mật khẩu mới:</label>
            <input type="password" name="confirm_password" required>

            <button type="submit">Cập nhật mật khẩu</button>
        </form>

        <div style="text-align:center; margin-top:20px;">
            <a href="thongtincanhan.php">Quay lại trang thông tin cá nhân</a>
        </div>
    </div>
</body>
</html>
