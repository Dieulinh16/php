<div class="cart-container" style="padding: 50px 10%; font-family: sans-serif;">
    <h1 style="text-transform: uppercase; letter-spacing: 5px; border-bottom: 2px solid #000; padding-bottom: 10px;">GIỎ HÀNG CỦA BẠN</h1>
    
    <table style="width:100%; border-collapse: collapse; margin-top: 20px;">
        <tr style="text-align: left; text-transform: uppercase; font-size: 12px; color: #666;">
            <th style="padding-bottom: 20px;">Sản phẩm</th>
            <th style="padding-bottom: 20px;">Size</th>
            <th style="padding-bottom: 20px;">Số lượng</th>
            <th style="padding-bottom: 20px; text-align: right;">Giá</th>
        </tr>   
 
<?php 
$total = 0;

if (!empty($_SESSION['cart'])):
    foreach ($_SESSION['cart'] as $index => $item):

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$item['id']]);
        $p = $stmt->fetch();

        if ($p):
            $subtotal = $p['price'] * $item['qty'];
            $total += $subtotal;
?>
<tr style="border-bottom:1px solid #eee;">

    <!-- TÊN -->
    <td>
        <strong><?= $p['name'] ?></strong>
    </td>

    <!-- SIZE -->
    <td>
        <form method="POST" action="?view=update_cart">
            <input type="hidden" name="index" value="<?= $index ?>">
            <select name="size" onchange="this.form.submit()">
                <option value="S" <?= $item['size']=='S'?'selected':'' ?>>S</option>
                <option value="M" <?= $item['size']=='M'?'selected':'' ?>>M</option>
                <option value="L" <?= $item['size']=='L'?'selected':'' ?>>L</option>
            </select>
        </form>
    </td>

    <!-- SỐ LƯỢNG dạng +/- -->
    <td>
        <div style="display:flex; align-items:center; gap:10px;">

            <!-- GIẢM -->
            <a href="?view=update_cart&action=minus&index=<?= $index ?>" 
               style="padding:5px 10px; background:#000; color:#fff; text-decoration:none;">-</a>

            <?= $item['qty'] ?>

            <!-- TĂNG -->
            <a href="?view=update_cart&action=plus&index=<?= $index ?>" 
               style="padding:5px 10px; background:#000; color:#fff; text-decoration:none;">+</a>

        </div>
    </td>

    <!-- GIÁ -->
    <td style="text-align:right;">
        <?= number_format($subtotal) ?>đ
    </td>

    <!-- XÓA -->
    <td>
        <a href="?view=delete_item&index=<?= $index ?>" 
           style="color:black; font-weight:bold; text-decoration:none;"
           onclick="return confirm('Xóa sản phẩm?')">
           ✕
        </a>
    </td>

</tr>
<?php 
        endif;
    endforeach;
else:
?>
<tr>
    <td colspan="4" style="padding: 50px 0; text-align: center; color: #999;">
        Giỏ hàng của bạn đang trống.
    </td>
</tr>
<?php 
endif;
?>
    </table>

    <h2 style="text-align: right; margin-top: 30px; letter-spacing: 2px;">Tổng: <?= number_format($total) ?> VNĐ</h2>

    <?php if ($total > 0): ?>
    <form action="index.php?view=invoice" method="POST" style="margin-top: 50px; max-width: 400px;">
    <div style="margin-bottom: 15px;">
        <input type="text" name="customer_name" placeholder="Họ tên của bạn" required 
               style="width: 100%; padding: 12px; border: 1px solid #ddd;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <input type="text" name="customer_phone" placeholder="Số điện thoại liên hệ" required 
               style="width: 100%; padding: 12px; border: 1px solid #ddd;">
    </div>

    <div style="margin-bottom: 20px;">
    <input type="text" name="customer_address" placeholder="Địa chỉ giao hàng" required 
           style="width: 100%; padding: 12px; border: 1px solid #ddd;">
</div>

<div style="margin-bottom: 20px; text-align: left;">
    <p style="font-weight: bold; margin-bottom: 10px;">Phương thức thanh toán:</p>
    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
        <input type="radio" name="payment_method" value="COD" checked> 
        Thanh toán khi nhận hàng (COD)
    </label>
    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
        <input type="radio" name="payment_method" value="Banking"> 
        Chuyển khoản ngân hàng
    </label>
</div>

<input type="hidden" name="total_amount" value="<?= $total ?>">
<button type="submit" name="btn_order" style="...">
    ĐẶT HÀNG & IN HÓA ĐƠN
</button>
</form>
    <?php endif; ?>
</div>