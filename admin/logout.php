<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php"); // Đổi đường dẫn về trang chính gốc của bạn
exit();
?>
