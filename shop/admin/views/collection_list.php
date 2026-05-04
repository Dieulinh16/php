<?php
$collections = $pdo->query("SELECT * FROM collections ORDER BY id DESC")->fetchAll();
?>

<h2>QUẢN LÝ BỘ SƯU TẬP</h2>

<a href="index.php?view=add_collection" 
   style="padding:10px 20px;background:#27ae60;color:#fff;text-decoration:none;">
   + Thêm bộ sưu tập
</a>

<table border="1" style="width:100%; margin-top:20px;">
    <tr>
        <th>ID</th>
        <th>Tên</th>
    </tr>

    <?php foreach($collections as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= $c['name'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>