<?php
if (isset($_POST['btn_add'])) {
    $name = $_POST['name'];

    $pdo->prepare("INSERT INTO collections (name) VALUES (?)")
        ->execute([$name]);

    echo "<script>alert('Thêm thành công'); window.location='index.php?view=collection';</script>";
}
?>

<h2>THÊM BỘ SƯU TẬP</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Tên bộ sưu tập" required>
    <button type="submit" name="btn_add">Lưu</button>
</form>