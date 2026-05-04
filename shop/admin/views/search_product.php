<?php 


// Lấy từ khóa từ thanh địa chỉ (URL)
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

// Truy vấn sản phẩm theo tên hoặc danh mục
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.name LIKE ? OR c.name LIKE ?
        ORDER BY p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(["%$keyword%", "%$keyword%"]);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả tìm kiếm - LIBÉ ADMIN</title>
    <style>
        /* Bạn hãy copy toàn bộ phần CSS của file products.php vào đây để giao diện đồng nhất */
        body { display: flex; margin: 0; font-family: Arial, sans-serif; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .main-content { flex: 1; margin-left: 250px; padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        .img-admin { width: 60px; height: 80px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>LIBÉ ADMIN</h2>
        <a href="index.php">Bảng điều khiển</a>
        <a href="index.php?view=products">Quản lý sản phẩm</a>
        <a href="index.php?view=orders">Quản lý đơn hàng</a>
        <a href="../index.php" style="color: #e74c3c;">Về trang người dùng</a>
    </div>

    <div class="main-content">
    <div style="display: flex; justify-content: space-between; align-items: center; background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <h2 style="margin: 0;">Kết quả tìm kiếm cho: "<?= htmlspecialchars($keyword) ?>"</h2>
        <a href="index.php?view=product" style="text-decoration: none; color: #3498db; font-weight: bold;">← Quay lại danh sách</a>
    </div>

        <?php if (count($products) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><img src="../public/images/<?= $p['image'] ?>" class="img-admin"></td>
                    <td><strong><?= $p['name'] ?></strong></td>
                    <td><?= $p['category_name'] ?></td>
                    <td><?= number_format($p['price']) ?>đ</td>
                    <td>
                        <a href="edit_product.php?id=<?= $p['id'] ?>" style="color: #3498db;">Sửa</a>
                        <a href="products.php?delete=<?= $p['id'] ?>" style="color: #e74c3c; margin-left: 10px;" onclick="return confirm('Xóa?')">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p style="padding: 20px; background: white;">Không tìm thấy sản phẩm nào phù hợp.</p>
        <?php endif; ?>
    </div>
</body>
</html>