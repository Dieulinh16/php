<?php
// 1. Xử lý xóa nếu có yêu cầu (Biến $pdo đã có sẵn từ index.php)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Lấy tên ảnh cũ để xóa khỏi thư mục (tùy chọn)
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists("../public/images/$img")) {
        unlink("../public/images/$img");
    }

    // Xóa trong database
    $sql = "DELETE FROM products WHERE id = ?";
    $pdo->prepare($sql)->execute([$id]);

    // Chuyển hướng về danh sách để cập nhật lại bảng
    echo "<script>window.location.href='index.php?view=product';</script>";
    exit;
}

// 2. Lấy danh sách sản phẩm
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Danh sách sản phẩm</h2>
    <a href="index.php?view=add_product" style="background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">+ Thêm sản phẩm</a>
</div>

<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
            <th style="padding: 15px; text-align: left;">ID</th>
            <th style="padding: 15px; text-align: left;">Ảnh</th>
            <th style="padding: 15px; text-align: left;">Tên sản phẩm</th>
            <th style="padding: 15px; text-align: left;">Giá</th>
            <th style="padding: 15px; text-align: left;">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($products as $row): ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 15px;"><?= $row['id'] ?></td>
            <td style="padding: 15px;">
                <img src="../public/images/<?= $row['image'] ?: 'default.jpg' ?>" width="50" style="object-fit: cover; height: 65px; border-radius: 4px;">
            </td>
            <td style="padding: 15px;"><strong><?= htmlspecialchars($row['name']) ?></strong></td>
            <td style="padding: 15px;"><?= number_format($row['price']) ?>đ</td>
            <td style="padding: 15px;">
                <a href="index.php?view=edit_product&id=<?= $row['id'] ?>" style="color: #2196f3; text-decoration: none;">Sửa</a> | 
                <a href="index.php?view=product&action=delete&id=<?= $row['id'] ?>" 
                   style="color: #f44336; text-decoration: none;" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>