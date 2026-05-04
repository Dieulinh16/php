<?php

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE id = ?";
    $pdo->prepare($sql)->execute([$id]);
}

// Xóa xong phải quay về index.php chứ không phải products.php
header("Location: index.php?view=product");
exit;