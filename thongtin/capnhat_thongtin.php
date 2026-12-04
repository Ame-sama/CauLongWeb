<?php
session_start();
require '../db.php'; // đường dẫn đến file kết nối database

if (!isset($_SESSION['user_id'])) {
    header('Location: DangNhap.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy dữ liệu từ form POST
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$sdt = trim($_POST['sdt']);
$dia_chi = trim($_POST['dia_chi']);

// Validate đơn giản (bạn có thể bổ sung thêm)
if (empty($username) || empty($email)) {
    $_SESSION['error'] = "Tên đăng nhập và email không được để trống.";
    header('Location: thongtincanhan.php');
    exit;
}

// Cập nhật thông tin vào database
$stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, sdt = ?, dia_chi = ? WHERE id = ?");
$stmt->bind_param("ssssi", $username, $email, $sdt, $dia_chi, $user_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Cập nhật thông tin thành công!";
} else {
    $_SESSION['error'] = "Cập nhật thất bại: " . $stmt->error;
}

$stmt->close();
$conn->close();

header('Location: thongtincanhan.php');
exit;
?>
