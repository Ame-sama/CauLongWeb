<?php
session_start();
include '../db.php';

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Dangnhap.php");
    exit();
}

include 'phanquyen.php';

if (!kiemTraQuyen('quanly_sanpham')) {
    echo "Bạn không có quyền truy cập chức năng này!";
    exit();
}
// Lấy danh sách đơn hàng
$sql = "SELECT * FROM don_hang ORDER BY ngay_dat DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Quản lý Đơn hàng - Admin</title>
    <style>
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: #fff;
            margin: 0;
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: cyan;
            margin-bottom: 40px;
            text-shadow: 0 0 10px #0ff;
        }
        .container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 30px;
            max-width: 1200px;
            margin: auto;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(4px);
        }
        th, td {
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
        }
        th {
            background-color: rgba(0, 255, 255, 0.2);
            color: cyan;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }
        tr:hover {
            background-color: rgba(0, 255, 255, 0.1);
        }
        a {
            color: #ff6666;
            text-decoration: none;
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 6px;
            background-color: rgba(255, 102, 102, 0.1);
            transition: background 0.3s, color 0.3s;
        }
        a:hover {
            background-color: #ff4d4d;
            color: white;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: #00e5ff;
            text-decoration: none;
            font-size: 18px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        @media screen and (max-width: 768px) {
            body { padding: 20px; }
            .container { padding: 15px; }
            table, th, td { font-size: 14px; }
        }
    </style>
</head>
<body>
    <h1>Quản lý Đơn hàng</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Ngày đặt</th>
                <th>Tên món hàng</th>
                <th>Trạng thái</th>
                <th>Tổng tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['sdt']) ?></td>
                        <td><?= htmlspecialchars($row['dia_chi']) ?></td>
                        <td><?= htmlspecialchars($row['ngay_dat']) ?></td>
                        <td>
                            <?php
                            // Lấy tên các sản phẩm thuộc đơn hàng này
                            $donhang_id = $row['id'];
                            $sql_items = "SELECT p.ten_san_pham 
                                          FROM chi_tiet_don_hang c 
                                          JOIN products p ON c.product_id = p.id 
                                          WHERE c.don_hang_id = $donhang_id";
                            $items_result = $conn->query($sql_items);
                            if ($items_result && $items_result->num_rows > 0) {
                                while ($item = $items_result->fetch_assoc()) {
                                    echo htmlspecialchars($item['ten_san_pham']) . "<br>";
                                }
                            } else {
                                echo "Không có sản phẩm";
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['trang_thai']) ?></td>
                        <td><?= number_format($row['tong_tien'], 0, ',', '.') ?>₫</td>
                        <td>
                            <a href="sua.php?id=<?= $row['id'] ?>">Xem</a>
                            <a href="xoa.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9" style="text-align:center;">Không có đơn hàng nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php" class="back-link">← Quay lại trang quản trị</a>
</body>
</html>

<?php $conn->close(); ?>
