<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "caulong";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");


if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
include 'phanquyen.php';

if (!kiemTraQuyen('quanly_sanpham')) {
    echo "Bạn không có quyền truy cập chức năng này!";
    exit();
}
// Xử lý xóa
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM products WHERE id = $delete_id");
    header("Location: products.php");
    exit();
}

// Xử lý thêm
if (isset($_POST['add'])) {
    $ten_san_pham = $_POST['ten_san_pham'];
    $soluong = intval($_POST['soluong']);
    $loai = intval($_POST['loai']);
    $mo_ta = $_POST['mo_ta'];
    $gia = floatval($_POST['gia']);
    $giamgia = floatval($_POST['giamgia']);
    $luot_mua = intval($_POST['luot_mua']);

    $hinh_anh = '';
    if ($_FILES['hinh_anh']['name']) {
        $uploadDir = "image/";
        $hinh_anh = basename($_FILES["hinh_anh"]["name"]);
        $targetFile = $uploadDir . $hinh_anh;
        move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO products (ten_san_pham, soluong, Loại, mo_ta, gia, Giamgia, hinh_anh, luot_mua) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siisddsi", $ten_san_pham, $soluong, $loai, $mo_ta, $gia, $giamgia, $hinh_anh, $luot_mua);
    $stmt->execute();
    $stmt->close();
    header("Location: products.php");
    exit();
}

// Xử lý cập nhật
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $ten_san_pham = $_POST['ten_san_pham'];
    $soluong = intval($_POST['soluong']);
    $loai = intval($_POST['loai']);
    $mo_ta = $_POST['mo_ta'];
    $gia = floatval($_POST['gia']);
    $giamgia = floatval($_POST['giamgia']);
    $luot_mua = intval($_POST['luot_mua']);

    $hinh_anh = $_POST['old_image'];
    if (!empty($_FILES['hinh_anh']['name'])) {
        $uploadDir = "image/";
        $hinh_anh = basename($_FILES["hinh_anh"]["name"]);
        $targetFile = $uploadDir . $hinh_anh;
        move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("UPDATE products SET ten_san_pham=?, soluong=?, Loại=?, mo_ta=?, gia=?, Giamgia=?, hinh_anh=?, luot_mua=? WHERE id=?");
    $stmt->bind_param("siisddsii", $ten_san_pham, $soluong, $loai, $mo_ta, $gia, $giamgia, $hinh_anh, $luot_mua, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: products.php");
    exit();
}

// Nếu đang sửa thì lấy dữ liệu sản phẩm
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_result = $conn->query("SELECT * FROM products WHERE id = $edit_id");
    if ($edit_result->num_rows > 0) {
        $edit_data = $edit_result->fetch_assoc();
    }
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <style>
    body {
        font-family: 'Playfair Display', serif;
        background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
        color: #f0f0f0;
        margin: 0;
        padding: 40px 20px;
    }

    .container {
        max-width: 1100px;
        margin: auto;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    h2, h3 {
        color: cyan;
        text-shadow: 0 0 8px rgba(0, 255, 255, 0.6);
        border-bottom: 2px solid cyan;
        padding-bottom: 10px;
    }

    form {
        margin-bottom: 30px;
    }

    form input[type="text"],
    form input[type="number"],
    form input[type="file"],
    form button {
        margin: 10px 0;
        padding: 12px 15px;
        width: 100%;
        border-radius: 10px;
        border: none;
        background: rgba(0, 0, 0, 0.2);
        color: #fff;
        font-size: 15px;
        box-shadow: inset 0 0 5px rgba(0, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    form input:focus {
        outline: none;
        background: rgba(0, 0, 0, 0.3);
        box-shadow: 0 0 8px rgba(0, 255, 255, 0.5);
    }

    form button {
        background-color: cyan;
        color: #000;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 0 10px cyan;
    }

    form button:hover {
        background-color: #00e5ff;
        box-shadow: 0 0 15px #00e5ff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 14px 10px;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: #f0f0f0;
    }

    th {
        background: rgba(0, 255, 255, 0.1);
        color: cyan;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
    }

    tr:nth-child(even) {
        background: rgba(255, 255, 255, 0.03);
    }

    img {
        width: 60px;
        height: auto;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 0 5px rgba(0,255,255,0.3);
    }

    a {
        color:rgb(0, 255, 102) ;
        background-color: rgba(198, 17, 32, 0.05);
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        display: inline-block;
    }

    a:hover {
        color: #000;
        background-color: cyan;
        box-shadow: 0 0 10px cyan;
        text-decoration: none;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Quản lý sản phẩm</h2>

    <h3><?= $edit_data ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h3>
    <form action="" method="post" enctype="multipart/form-data">
        <?php if ($edit_data): ?>
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <input type="hidden" name="old_image" value="<?= htmlspecialchars($edit_data['hinh_anh']) ?>">
        <?php endif; ?>
        <input type="text" name="ten_san_pham" placeholder="Tên sản phẩm" required value="<?= $edit_data['ten_san_pham'] ?? '' ?>">
        <input type="number" name="soluong" placeholder="Số lượng" required value="<?= $edit_data['soluong'] ?? '' ?>">
        <input type="number" name="loai" placeholder="Loại (1=Áo, 2=Vợt, 3=Giày, 4=Phụ kiện)" required value="<?= $edit_data['Loại'] ?? '' ?>">
        <input type="text" name="mo_ta" placeholder="Mô tả" required value="<?= $edit_data['mo_ta'] ?? '' ?>">
        <input type="number" name="gia" placeholder="Giá" step="0.01" required value="<?= $edit_data['gia'] ?? '' ?>">
        <input type="number" name="giamgia" placeholder="Giảm giá" step="0.01" value="<?= $edit_data['Giamgia'] ?? '' ?>">
        <input type="number" name="luot_mua" placeholder="Lượt mua" required value="<?= $edit_data['luot_mua'] ?? '' ?>">
        <input type="file" name="hinh_anh" accept="image/*">
        <button type="submit" name="<?= $edit_data ? 'update' : 'add' ?>">
            <?= $edit_data ? ' Cập nhật sản phẩm' : '➕ Thêm sản phẩm' ?>
        </button>
    </form>

    <h3>Danh sách sản phẩm</h3>
    <table>
        <tr>
            <th>ID</th><th>Tên</th><th>Số lượng</th><th>Loại</th><th>Mô tả</th>
            <th>Giá</th><th>Giảm giá</th><th>Ảnh</th><th>Lượt mua</th><th>Hành động</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['ten_san_pham']) ?></td>
                <td><?= $row['soluong'] ?></td>
                <td><?= $row['Loại'] ?></td>
                <td><?= htmlspecialchars($row['mo_ta']) ?></td>
                <td><?= number_format($row['gia'], 0, ',', '.') ?>đ</td>
                <td><?= number_format($row['Giamgia'], 0, ',', '.') ?>đ</td>
                <td><img src="image/<?= htmlspecialchars($row['hinh_anh']) ?>" alt="Ảnh sản phẩm"></td>
                <td><?= $row['luot_mua'] ?></td>
                <td>
    <div style="display: flex; justify-content: center; gap: 10px;">
        <a href="?edit_id=<?= $row['id'] ?>">Sửa</a>
        <a href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>
    </div>
</td>

            </tr>
        <?php endwhile; ?>
    </table>
        <a href="index.php" class="back-link">← Quay lại trang quản trị</a>

</div>

</body>
</html>

<?php $conn->close(); ?>
