<?php 
// Không require database ở đây nữa vì index.php đã có rồi
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$collections = $pdo->query("SELECT * FROM collections")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['size'])) {
    echo "Chưa nhập size!";
    exit;
    }
    $name = $_POST['name'];
    $price = $_POST['price'];
    $cat_id = $_POST['category_id'];
    $collection_id = $_POST['collection_id'];
    $description = $_POST['description'];

    // upload ảnh
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../public/images/" . $image);

    // ✅ INSERT ĐÚNG
    $pdo->prepare("
        INSERT INTO products (name, price, category_id, collection_id, image, description)
        VALUES (?, ?, ?, ?, ?, ?)
    ")->execute([$name, $price, $cat_id, $collection_id, $image, $description]);

    $product_id = $pdo->lastInsertId();

    // lưu size
    foreach ($_POST['size'] as $size => $stock) {
        if ($stock > 0) {
            $pdo->prepare("
                INSERT INTO product_sizes (product_id, size, stock)
                VALUES (?, ?, ?)
            ")->execute([$product_id, $size, $stock]);
        }
    }

    header("Location: index.php?view=product");
    exit;
}
?>

<div style="max-width: 600px;">
    <h2>THÊM SẢN PHẨM MỚI</h2>
    <form method="POST" enctype="multipart/form-data" style="background: #fff; padding: 20px; border-radius: 8px;">
        <label>Tên sản phẩm:</label><br>
        <input type="text" name="name" style="width: 100%; padding: 8px; margin: 10px 0;" required><br>
        <label>Size & Số lượng:</label><br>
        S: <input type="number" name="size[S]" value="0"><br>
        M: <input type="number" name="size[M]" value="0"><br>
        L: <input type="number" name="size[L]" value="0"><br>
        XL: <input type="number" name="size[XL]" value="0"><br>
        <label>Giá (VNĐ):</label><br>
        <input type="number" name="price" style="width: 100%; padding: 8px; margin: 10px 0;" required><br>
        
        <label>Danh mục:</label><br>
        <select name="category_id" style="width: 100%; padding: 8px; margin: 10px 0;">
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select><br>
        <label>Bộ sưu tập:</label><br>
            <select name="collection_id" style="width: 100%; padding: 8px; margin: 10px 0;">
            <option value="">-- Chọn bộ sưu tập --</option>
             <?php foreach($collections as $col): ?>
                 <option value="<?= $col['id'] ?>"><?= $col['name'] ?></option>
            <?php endforeach; ?>
        </select><br>
        
        <label>Ảnh sản phẩm:</label><br>
        <input type="file" name="image" style="margin: 10px 0;" required><br><br>
        <label>Mô tả:</label>
        <textarea name="description"></textarea>
        
        <button type="submit" style="background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">LƯU SẢN PHẨM</button>
        <a href="index.php?view=dashboard" style="margin-left: 10px; color: #666;">Hủy bỏ</a>
    </form>
</div>