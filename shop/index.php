<?php
session_start();
require_once 'config/database.php';

// 3. Gọi Header (Phần đầu trang)
include 'includes/header.php';

// 4. Điều hướng các trang (Router)
$view = $_GET['view'] ?? 'home';

switch($view) {
    case 'cart':
        include 'views/cart.php';
        break;
    case 'invoice':
        include 'views/invoice.php';
        break;
    case 'product_detail':
    include 'views/product_detail.php';
    break;
    case 'add_to_cart':
    include 'views/add_to_cart.php';
    break;
    case 'update_cart':
    include 'views/update_cart.php';
    break;

    case 'delete_item':
    include 'views/delete_item.php';
    break;
    case 'my_orders':
    include 'views/my_orders.php';
    break;
    default:
        include 'views/home.php';
        break;
}

// 5. Gọi Footer (Phần cuối trang)
include 'includes/footer.php';
?>