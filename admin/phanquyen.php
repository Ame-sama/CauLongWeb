<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
function kiemTraQuyen($yeuCau) {
    $role = $_SESSION['role'] ?? 'guest';

    $quyen = [
        'guest' => ['xem'],
        'user' => ['xem', 'mua'],
        'manager' => ['xem', 'mua', 'quanly_sanpham'],
        'admin' => ['xem', 'mua', 'quanly_sanpham', 'quanly_nguoidung']
    ];

    return in_array($yeuCau, $quyen[$role]);
}
?>
