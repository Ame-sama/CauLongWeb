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
if (!isset($_GET['id'])) {
    header("Location: donhang.php");
    exit();
}

$id = intval($_GET['id']);

// Xử lý khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trang_thai = $conn->real_escape_string($_POST['trang_thai']);
    $dia_chi = $conn->real_escape_string($_POST['dia_chi']);

    $sql_update = "UPDATE don_hang SET trang_thai='$trang_thai', dia_chi='$dia_chi' WHERE id=$id";
    if ($conn->query($sql_update) === TRUE) {
        header("Location: donhang.php?msg=Cập nhật đơn hàng thành công");
        exit();
    } else {
        $error = "Lỗi cập nhật: " . $conn->error;
    }
}

// Lấy dữ liệu đơn hàng để hiển thị form
$sql = "SELECT * FROM don_hang WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    echo "Không tìm thấy đơn hàng.";
    exit();
}

$order = $result->fetch_assoc();

// Nếu trạng thái chưa phải "Đã giao", cập nhật đồng bộ vào database
if ($order['trang_thai'] !== 'Đã giao') {
    $conn->query("UPDATE don_hang SET trang_thai='Đã giao' WHERE id=$id");
    $order['trang_thai'] = 'Đã giao';
}
// ----------------------------------------------

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Sửa Đơn hàng #<?= $id ?></title>
    <style>
        /* (CSS giữ nguyên như code gốc bạn đã cung cấp) */
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to right,rgb(21, 51, 64), #203a43, #2c5364);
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

        form {
            max-width: 600px;
            margin: auto;
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
        }

        label {
            display: block;
            margin-bottom: 20px;
            font-size: 16px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background-color: rgba(0, 0, 0, 0.3);
            color: #fff;
            font-size: 15px;
            backdrop-filter: blur(4px);
        }

        input[disabled] {
            opacity: 0.6;
        }

        textarea {
            resize: vertical;
            min-height: 60px;
        }

        input[type="submit"] {
            background-color: #00e5ff;
            color: #000;
            font-weight: bold;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 10px;
            font-size: 16px;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #00cccc;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #00e5ff;
            text-decoration: none;
            font-size: 18px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        p > a[href="donhang.php"] {
            color: #ff4d4d;
            font-weight: bold;
            font-size: 18px;
            text-decoration: none;
        }

        p > a[href="donhang.php"]:hover {
            color: #ff1a1a;
            text-decoration: underline;
        }

        @media screen and (max-width: 768px) {
            body {
                padding: 20px;
            }

            form {
                padding: 20px;
            }

            input[type="text"],
            textarea,
            select {
                font-size: 14px;
            }

            input[type="submit"] {
                font-size: 15px;
            }
        }
    </style>

</head>
<body>
    <h1>Sửa Đơn hàng #<?= $id ?></h1>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Username:
            <input type="text" value="<?= htmlspecialchars($order['username']) ?>" disabled>
        </label>

        <label>Số điện thoại:
            <input type="text" value="<?= htmlspecialchars($order['sdt']) ?>" disabled>
        </label>

        <label>Địa chỉ:
            <textarea name="dia_chi" required><?= htmlspecialchars($order['dia_chi']) ?></textarea>
        </label>

      <label>Trạng thái:
    <input type="text" value="Đã giao" readonly style="width:100%; padding:10px 12px; border-radius:8px; border:none; background-color: rgba(0,0,0,0.3); color:#fff; font-size:15px;">
    <input type="hidden" name="trang_thai" value="Đã giao">
</label>


        <input type="submit" value="Cập nhật">
    </form>

    <p><a href="donhang.php">← Quay lại danh sách đơn hàng</a></p>
</body>
</html>

<?php
$conn->close();
?>
