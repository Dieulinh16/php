<?php
// Lấy dữ liệu cho Dashboard
$countProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$newOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Chờ duyệt'")->fetchColumn() ?: 0;
$latestProducts = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5")->fetchAll();
?>

<style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .stat-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #2c3e50; }
    .stat-card h3 { margin: 0; font-size: 14px; color: #7f8c8d; text-transform: uppercase; }
    .stat-card p { margin: 10px 0 0; font-size: 28px; font-weight: bold; color: #2c3e50; }
    
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table th { background: #f8f9fa; padding: 12px; text-align: left; font-size: 13px; color: #666; border-bottom: 2px solid #eee; }
    table td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
    .prod-img { width: 40px; height: 55px; object-fit: cover; border-radius: 4px; }
    .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; background: #e1f5fe; color: #0288d1; }
</style>

<h1>Bảng điều khiển</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Tổng Sản phẩm</h3>
        <p><?= $countProducts ?></p>
    </div>
    <div class="stat-card" style="border-left-color: #27ae60;">
        <h3>Đơn hàng mới</h3>
        <p><?= $newOrders ?></p>
    </div>
    <div class="stat-card" style="border-left-color: #f39c12;">
        <h3>Doanh thu</h3>
        <p>12.5M</p>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-top: 40px;">
    <h3 style="margin: 0;">Sản phẩm mới cập nhật</h3>
    <a href="index.php?view=add_product" style="background: #27ae60; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">+ Thêm mới</a>
</div>

<table>
    <thead>
        <tr>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($latestProducts as $p): ?>
        <tr>
            <td><img src="../public/images/<?= htmlspecialchars($p['image']) ?: 'default.jpg' ?>" class="prod-img"></td>
            <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
            <td><?= number_format($p['price']) ?>đ</td>
            <td><span class="status-badge">Đang hiển thị</span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>