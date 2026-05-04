<?php
if (!isset($_GET['id'])) {
    echo "Không có ID!";
    exit;
}

$id = $_GET['id'];

// Lấy dữ liệu danh mục
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    echo "Không tìm thấy danh mục!";
    exit;
}

// Xử lý cập nhật
if (isset($_POST['btn_update'])) {
    $name = $_POST['cat_name'];

    $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $stmt->execute([$name, $id]);

    echo "<script>alert('Cập nhật thành công!'); window.location='index.php?view=category';</script>";
}
?>

<div style="padding:20px;">
    <h2>SỬA DANH MỤC</h2>
    <form method="POST">
        <input type="text" name="cat_name" value="<?= htmlspecialchars($cat['name']) ?>" required
               style="padding:10px; width:300px;">
        <br><br>
        <button type="submit" name="btn_update" style="padding:10px 20px;">CẬP NHẬT</button>
    </form>
</div>