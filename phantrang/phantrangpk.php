<?php
include 'db.php';

$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// ✅ Tính tổng sản phẩm theo loại = 1
$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE Loại = 4");
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

// ✅ Lấy sản phẩm theo phân trang
$sql = "SELECT id, ten_san_pham, hinh_anh, gia FROM products WHERE Loại = 1 LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>