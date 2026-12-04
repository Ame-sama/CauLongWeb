<?php
session_start();
include '../db.php';

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_id']) ) {
    header("Location: ../DangNhap.php");
    exit();
}
include 'phanquyen.php';

if (!kiemTraQuyen('quanly_sanpham')) {
    echo "Bạn không có quyền truy cập chức năng này!";
    exit();
}
// Kiểm tra tham số id hợp lệ
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Bắt đầu transaction để đảm bảo xóa đồng bộ
    $conn->begin_transaction();

    try {
        // Bước 1: Xóa chi tiết đơn hàng liên quan
        $stmt1 = $conn->prepare("DELETE FROM chi_tiet_don_hang WHERE don_hang_id = ?");
        $stmt1->bind_param("i", $id);
        if (!$stmt1->execute()) {
            throw new Exception("Lỗi khi xóa chi tiết đơn hàng: " . $stmt1->error);
        }
        $stmt1->close();

        // Bước 2: Xóa đơn hàng
        $stmt2 = $conn->prepare("DELETE FROM don_hang WHERE id = ?");
        $stmt2->bind_param("i", $id);
        if (!$stmt2->execute()) {
            throw new Exception("Lỗi khi xóa đơn hàng: " . $stmt2->error);
        }
        $stmt2->close();

        // Commit transaction
        $conn->commit();

        // Xóa thành công, chuyển hướng
        header("Location: donhang.php?msg=Xóa đơn hàng thành công");
        exit();
    } catch (Exception $e) {
        // Rollback khi lỗi
        $conn->rollback();
        echo $e->getMessage();
    }
} else {
    // Nếu id không hợp lệ hoặc không tồn tại, quay về trang danh sách
    header("Location: donhang.php");
    exit();
}

$conn->close();
?>
