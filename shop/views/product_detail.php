<?php
if (!isset($_GET['id'])) {
    echo "Không có sản phẩm!";
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
$sizes = $pdo->prepare("
SELECT * FROM product_sizes 
WHERE product_id=? AND stock > 0
");
$sizes->execute([$id]);

if (!$product) {
    echo "Không tìm thấy sản phẩm!";
    exit;
}
?>

<div style="display:flex; gap:50px; padding:50px;">

    <!-- ẢNH -->
    <div style="flex:1;">
        <img src="public/images/<?= $product['image'] ?>" width="100%">
    </div>

    <!-- THÔNG TIN -->
    <div style="flex:1;">
        <h2><?= $product['name'] ?></h2>
        <h3><?= number_format($product['price']) ?>đ</h3>

       <form method="POST" action="index.php?view=add_to_cart">
    
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

    <p>Kích thước:</p>
    <select name="size" required>
        <option value="">-- Chọn size --</option>
        <?php foreach($sizes as $s): ?>
            <option value="<?= $s['size'] ?>">
                <?= $s['size'] ?> (còn <?= $s['stock'] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <p>Số lượng:</p>
    <input type="number" name="quantity" value="1" min="1">

    <br><br>

    <button type="submit">THÊM VÀO GIỎ HÀNG</button>
</form>

    <hr>

    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
    </div>

</div>