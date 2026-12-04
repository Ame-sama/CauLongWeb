
<?php
include "db.php";

$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

$sql = "SELECT * FROM products ORDER BY id LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>
