<?php
require_once '../config/database.php';

// ✅ GIỮ xử lý đơn hàng
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")
        ->execute([$status, $order_id]);
}
if (isset($_GET['action']) && $_GET['action'] == 'delete_category') {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);

    echo "<script>alert('Đã xóa!'); window.location='index.php?view=category';</script>";
    exit;
}
?>

<style>
body {
    display: flex;
    margin: 0;
    font-family: Arial;
}
.sidebar {
    width: 250px;
    background: #2c3e50;
    color: white;
    min-height: 100vh;
    padding: 20px;
}
.sidebar a {
    display: block;
    color: white;
    padding: 10px;
    text-decoration: none;
}
.sidebar a:hover {
    background: #34495e;
}
.main-content {
    flex: 1;
    padding: 20px;
}
</style>


<?php include 'includes/sidebar.php'; ?>

<div class="main-content">

<?php
$view = $_GET['view'] ?? 'dashboard';

switch ($view) {

    case 'product':
        include 'views/products.php';
        break;

    case 'add_product':
        include 'views/add_product.php';
        break;
    case 'edit_product':
        include 'views/edit_product.php';
        break;

    case 'edit_category':
        include 'views/edit_category.php';
        break;

    case 'category':
        include 'views/category_list.php';
        break;

    case 'add_category':
        include 'views/add_category.php';
        break;

    case 'collection':
        include 'views/collection_list.php';
        break;

    case 'add_collection':
        include 'views/add_collection.php';
        break;

    case 'orders':
        include 'views/orders.php'; // ✅ sửa lại đúng
        break;

    default:
        include 'views/dashboard.php';
        break;
}
?>

</div>