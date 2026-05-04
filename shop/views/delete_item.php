<?php
session_start();

if (isset($_GET['index'])) {
    $index = $_GET['index'];

    unset($_SESSION['cart'][$index]);

    // reset lại index (rất quan trọng)
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: index.php?view=cart");
exit;