<?php
if (isset($_POST['btn_add'])) {
    $name = $_POST['cat_name'];
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);

    echo "<script>alert('Thành công!'); window.location='index.php?view=category';</script>";
}
?>
<form method="POST" style="padding: 20px;">
    <h3>Thêm danh mục mới</h3>
    <input type="text" name="cat_name" placeholder="Tên danh mục (VD: BST Hè 2026)" required style="padding: 10px; width: 300px;">
    <button type="submit" name="btn_add" style="padding: 10px 20px; background: #27ae60; color: #fff; border: none;">LƯU LẠI</button>
</form>