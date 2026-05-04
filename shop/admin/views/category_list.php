<?php
$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>
<div style="padding: 20px;">
    <h2>QUẢN LÝ DANH MỤC</h2>
    <a href="index.php?view=add_category" style="padding: 10px 20px; background: #000; color: #fff; text-decoration: none;">+ THÊM DANH MỤC MỚI</a>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr style="background: #f4f4f4; text-align: left;">
            <th style="padding: 15px;">ID</th>
            <th>Tên danh mục</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($categories as $cat): ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 15px;">#<?= $cat['id'] ?></td>
            <td><?= htmlspecialchars($cat['name']) ?></td>
            <td>
                <a href="index.php?view=edit_category&id=<?= $cat['id'] ?>">Sửa</a>
                <a href="index.php?action=delete_category&id=<?= $cat['id'] ?>" 
                onclick="return confirm('Xóa danh mục này?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>