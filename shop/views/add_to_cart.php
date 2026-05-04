<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['product_id'];
    $size = $_POST['size'];
    $qty = (int)$_POST['quantity'];

    if (!$size) {
        echo "<script>alert('Vui lòng chọn size'); history.back();</script>";
        exit;
    }

    // check tồn kho
    $stmt = $pdo->prepare("
        SELECT stock FROM product_sizes 
        WHERE product_id=? AND size=?
    ");
    $stmt->execute([$id, $size]);
    $sizeData = $stmt->fetch();

    if (!$sizeData || $sizeData['stock'] < $qty) {
        echo "<script>alert('Size này đã hết hàng!'); history.back();</script>";
        exit;
    }
    $pdo->prepare("
        UPDATE product_sizes 
        SET stock = stock - ? 
        WHERE product_id=? AND size=?
    ")->execute([$qty, $id, $size]);

    // tạo cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;

    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id && $item['size'] == $size) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $id,
            'size' => $size,
            'qty' => $qty
        ];
    }

    header("Location: index.php?view=cart");
    exit;
}