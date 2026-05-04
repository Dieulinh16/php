<?php
session_start();

// kiểm tra tồn tại cart
if (!isset($_SESSION['cart'])) {
    header("Location: index.php?view=cart");
    exit;
}

// LẤY INDEX
$index = $_GET['index'] ?? $_POST['index'] ?? null;

if ($index === null || !isset($_SESSION['cart'][$index])) {
    header("Location: index.php?view=cart");
    exit;
}

// 👉 TĂNG
if (isset($_GET['action']) && $_GET['action'] == 'plus') {
    $_SESSION['cart'][$index]['qty']++;
}

// 👉 GIẢM
if (isset($_GET['action']) && $_GET['action'] == 'minus') {
    $_SESSION['cart'][$index]['qty']--;

    if ($_SESSION['cart'][$index]['qty'] <= 0) {
        unset($_SESSION['cart'][$index]);
    }
}

// 👉 UPDATE SIZE (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['size'])) {
    $_SESSION['cart'][$index]['size'] = $_POST['size'];
}

// reset lại index mảng
$_SESSION['cart'] = array_values($_SESSION['cart']);

header("Location: index.php?view=cart");
exit;