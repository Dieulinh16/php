<?php 
echo '<pre>';
print_r($_POST);
echo '</pre>';
// Bật báo lỗi để kiểm tra nếu có vấn đề
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) { header("Location: index.php?view=product"); exit(); }
$id = $_GET['id'];

// Lấy thông tin sản phẩm
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) { die("Không tìm thấy sản phẩm!"); }
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$sizes = $pdo->prepare("SELECT * FROM product_sizes WHERE product_id=?");
$sizes->execute([$id]);
$sizeData = [];
foreach ($sizes as $s) {
    $sizeData[$s['size']] = $s['stock'];
}


// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $cat_id = $_POST['category_id'];
    $description = $_POST['description'];

    // xử lý ảnh
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../public/images/" . $image);
    } else {
        $image = $_POST['old_image'];
    }

    // UPDATE sản phẩm
    $pdo->prepare("
        UPDATE products 
        SET name=?, price=?, category_id=?, image=?, description=? 
        WHERE id=?
    ")->execute([$name, $price, $cat_id, $image, $description, $id]);

    // ❗ XÓA size cũ
    $pdo->prepare("DELETE FROM product_sizes WHERE product_id=?")->execute([$id]);

    // ❗ THÊM lại size mới
    if (isset($_POST['size'])) {
        foreach ($_POST['size'] as $size => $stock) {
            if ($stock > 0) {
                $pdo->prepare("
                    INSERT INTO product_sizes (product_id, size, stock)
                    VALUES (?, ?, ?)
                ")->execute([$id, $size, $stock]);
            }
        }
    }

    header("Location: index.php?view=product");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <style>
        body { font-family: Arial; background: #f4f7f6; padding: 40px; }
        .form-edit { background: white; padding: 30px; max-width: 500px; margin: auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; }
        button { background: #3498db; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-edit">
        <h2>Sửa sản phẩm: <?= htmlspecialchars($p['name']) ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
            <input type="number" name="price" value="<?= $p['price'] ?>" required>
            <select name="category_id">
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $p['category_id'] ? 'selected' : '' ?>>
                        <?= $c['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p>Ảnh hiện tại: <?= $p['image'] ?></p>
            <input type="hidden" name="old_image" value="<?= $p['image'] ?>">
            <label>Chọn ảnh mới (nếu muốn thay đổi):</label>
            <input type="file" name="image">
            <label>Mô tả:</label>
            <textarea name="description"><?= htmlspecialchars($p['description']) ?></textarea>
            <label>Size:</label><br>
            S: <input type="number" name="size[S]" value="<?= $sizeData['S'] ?? 0 ?>"><br>
            M: <input type="number" name="size[M]" value="<?= $sizeData['M'] ?? 0 ?>"><br>
            L: <input type="number" name="size[L]" value="<?= $sizeData['L'] ?? 0 ?>"><br>
            XL: <input type="number" name="size[XL]" value="<?= $sizeData['XL'] ?? 0 ?>"><br>
            <button type="submit">CẬP NHẬT SẢN PHẨM</button>
            <p style="text-align: center;"><a href="index.php?view=product" style="color: #888; text-decoration: none;">Hủy bỏ</a></p>
        </form>
    </div>
</body>
</html>