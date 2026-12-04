<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: DangNhap.php");
    exit();
}

include 'phanquyen.php';

if (!kiemTraQuyen('quanly_nguoidung')) {
    echo "Bạn không có quyền truy cập chức năng này!";
    exit();
}

// Kiểm tra id user cần sửa
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$id = intval($_GET['id']);

// Lấy dữ liệu user hiện tại
$sql = "SELECT * FROM users WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Người dùng không tồn tại.";
    exit();
}

$user = $result->fetch_assoc();

$error = "";
$success = "";

// Xử lý submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_id = intval($_GET['id']);  // id cũ lấy từ URL
    $new_id = intval($_POST['new_id']); // id mới từ form

    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $sdt = $conn->real_escape_string(trim($_POST['sdt']));
    $dia_chi = $conn->real_escape_string(trim($_POST['dia_chi']));
    $role_id = intval($_POST['role_id']);

    if ($new_id <= 0 || $username === "" || $email === "" || $sdt === "" || $dia_chi === "") {
        $error = "Vui lòng điền đầy đủ tất cả các trường và ID hợp lệ.";
    } else {
        // Kiểm tra id mới có trùng với id khác không (ngoại trừ chính bản ghi này)
        $check_sql = "SELECT id FROM users WHERE id = $new_id AND id != $old_id";
        $check_result = $conn->query($check_sql);
        if ($check_result->num_rows > 0) {
            $error = "ID mới đã tồn tại, vui lòng chọn ID khác.";
        } else {
            // Cập nhật database với id mới
            $sql_update = "UPDATE users SET id=$new_id, username='$username', email='$email', sdt='$sdt', dia_chi='$dia_chi', role_id=$role_id WHERE id=$old_id";
            if ($conn->query($sql_update) === TRUE) {
                $success = "Cập nhật thành công!";
                // Cập nhật lại biến $id và lấy dữ liệu mới
                $id = $new_id;
                $result = $conn->query("SELECT * FROM users WHERE id = $id");
                $user = $result->fetch_assoc();
            } else {
                $error = "Lỗi cập nhật: " . $conn->error;
            }
        }
    }
}

// Hàm chuyển role_id thành tên
function getRoleName($role_id) {
    return $role_id == 1 ? "Admin" : ($role_id == 2 ? "Khách hàng" : "Không rõ");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Sửa Người dùng #<?= $id ?></title>
    <style>
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: white;
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: cyan;
            margin-bottom: 30px;
            text-shadow: 0 0 10px #0ff;
        }
        form {
            max-width: 600px;
            margin: auto;
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(0,255,255,0.3);
        }
        label {
            display: block;
            margin-bottom: 20px;
            font-size: 16px;
        }
        input[type="text"], input[type="number"], select, textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            background-color: rgba(0,0,0,0.3);
            color: #fff;
            font-size: 15px;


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
        .message {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .error {
            color: #ff4d4d;
        }
        .success {
            color: #0f0;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #00e5ff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Sửa Người dùng #<?= $id ?></h1>

    <?php if ($error): ?>
        <p class="message error"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($success): ?>
        <p class="message success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>ID:
            <input type="number" name="new_id" value="<?= htmlspecialchars($user['id']) ?>" required min="1">
        </label>

        <label>Username:
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </label>

        <label>Email:
            <input type="text" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </label>

        <label>Số điện thoại:
            <input type="text" name="sdt" value="<?= htmlspecialchars($user['sdt']) ?>" required>
        </label>

        <label>Địa chỉ:
            <textarea name="dia_chi" required><?= htmlspecialchars($user['dia_chi']) ?></textarea>
        </label>

        <label>Vai trò:
            <select name="role_id" required>
                <option value="1" <?= $user['role_id'] == 1 ? 'selected' : '' ?>>Admin</option>
                <option value="2" <?= $user['role_id'] == 2 ? 'selected' : '' ?>>Khách hàng</option>
            </select>
        </label>

        <input type="submit" value="Cập nhật">
    </form>

    <p><a href="users.php" class="back-link">← Quay lại danh sách người dùng</a></p>
</body>
</html>

<?php
$conn->close();
?>
