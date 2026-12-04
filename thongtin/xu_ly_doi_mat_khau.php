<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: DangNhap.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Kiểm tra dữ liệu nhập
if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin.";
    header('Location: doimatkhau.php');
    exit;
}

if ($new_password !== $confirm_password) {
    $_SESSION['error'] = "Mật khẩu mới và xác nhận mật khẩu không khớp.";
    header('Location: doimatkhau.php');
    exit;
}

// Lấy mật khẩu hiện tại từ DB
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($hashed_password);
$stmt->fetch();
$stmt->close();

// Kiểm tra mật khẩu hiện tại (giả sử mật khẩu lưu dạng hash dùng password_hash)
if (!password_verify($current_password, $hashed_password)) {
    $_SESSION['error'] = "Mật khẩu hiện tại không đúng.";
    header('Location: doimatkhau.php');
    exit;
}

// Hash mật khẩu mới và cập nhật
$new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $new_hashed_password, $user_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Đổi mật khẩu thành công!";
} else {
    $_SESSION['error'] = "Đổi mật khẩu thất bại: " . $stmt->error;
}

$stmt->close();
$conn->close();

header('Location: doimatkhau.php');
exit;
?>
