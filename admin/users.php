<?php
session_start();
include '../db.php';  // Kết nối database, điều chỉnh đường dẫn nếu cần

// Kiểm tra đăng nhập và quyền admin (role_id = 1)
if (!isset($_SESSION['user_id']) ) {
    header("Location: ../DangNhap.php");
    exit();
}
include 'phanquyen.php';

if (!kiemTraQuyen('quanly_nguoidung')) {
    echo "Bạn không có quyền truy cập chức năng này!";
    exit();
}
// Lấy danh sách người dùng
$sql = "SELECT id, username, email, sdt, dia_chi, role_id FROM users ORDER BY id ASC";
$result = $conn->query($sql);

function getRoleName($role_id) {
    return $role_id == 1 ? "Admin" : ($role_id == 2 ? "Khách hàng" : "Không rõ");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng - Admin</title>
    <style>
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: white;
            text-align: center;
            padding: 40px;
        }
        .container {
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 30px;
            width: 90%;
            max-width: 1200px;
            margin: auto;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.4);
        }
        h1 {
            margin-bottom: 25px;
            color: cyan;
            text-shadow: 0 0 10px #00ffff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.05);
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        th {
            background: rgba(0, 255, 255, 0.1);
            color: cyan;
        }
        tr:nth-child(even) {
            background: rgba(255,255,255,0.03);
        }
        a {
            color: #ff5e5e;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }
        a:hover {
            color: #ff3c3c;
            text-decoration: underline;
        }
        .back-link {
            margin-top: 30px;
            display: inline-block;
            color: #0ff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
            color: #00e5ff;
        }
    </style>
</head>
<body>
    <h1>Quản lý Người dùng</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Vai trò</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['sdt']) ?></td>
                        <td><?= htmlspecialchars($row['dia_chi']) ?></td>
                        <td><?= getRoleName($row['role_id']) ?></td>
                        <td>
                            <a href="sua_user.php?id=<?= $row['id'] ?>">Sửa</a>
                            <a href="xoa_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center;">Không có người dùng nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php" class="back-link">← Quay lại trang quản trị</a>
</body>
</html>

<?php
$conn->close();
?>
