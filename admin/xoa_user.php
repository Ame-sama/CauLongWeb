<?php
session_start();
include '../db.php';

// Kiểm tra quyền admin (nếu có)
if (!isset($_SESSION['user_id']) ) {
    echo "Bạn không có quyền truy cập.";
    exit();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}

include 'phanquyen.php';

if (!kiemTraQuyen('quanly_nguoidung')) {
    echo "Bạn không có quyền truy cập chức năng này!";
    exit();
}

// Kiểm tra ID người dùng cần xoá
if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Không cho admin tự xoá chính mình
    if ($user_id == $_SESSION['user_id']) {
        echo "Bạn không thể xoá chính mình!";
        exit();
    }

    // Thực hiện xoá
    $query = "DELETE FROM users WHERE id = $user_id";
    if (mysqli_query($conn, $query)) {
        header("Location: users.php?msg=deleted");
        exit();
    } else {
        echo "Lỗi khi xoá: " . mysqli_error($conn);
    }
} else {
    echo "Thiếu ID người dùng.";
}
?>
