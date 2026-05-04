<?php
// Kiểm tra nếu giỏ hàng trống thì không cho đặt hàng
if (empty($_SESSION['cart'])) {
    echo "<script>alert('Giỏ hàng trống!'); window.location='index.php';</script>";
    exit();
}

if (isset($_POST['btn_order'])) {
    $name = $_POST['customer_name'];
    $phone = $_POST['customer_phone'];
    $address = $_POST['customer_address'];
    $total = $_POST['total_amount'];

    $payment_method = $_POST['payment_method'] ?? 'COD';

    try {
        $pdo->beginTransaction(); // Bắt đầu giao dịch để đảm bảo an toàn dữ liệu

        // 1. Lưu vào bảng orders
        $stmt = $pdo->prepare("
        INSERT INTO orders 
        (customer_name, customer_phone, customer_address, total_amount, payment_method) 
        VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $phone, $address, $total, $payment_method]);
        $order_id = $pdo->lastInsertId();

        // 2. Lưu chi tiết từng sản phẩm vào order_details
       foreach ($_SESSION['cart'] as $item) {

    $p_stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $p_stmt->execute([$item['id']]);
    $product = $p_stmt->fetch();

    if (!$product) {
        throw new Exception("Sản phẩm ID " . $item['id'] . " không tồn tại!");
    }

    $detail_stmt = $pdo->prepare("
        INSERT INTO order_details 
        (order_id, product_id, quantity, price, size) 
        VALUES (?, ?, ?, ?, ?)
    ");

    $detail_stmt->execute([
        $order_id,
        $item['id'],
        $item['qty'],
        $product['price'],
        $item['size']
    ]);
}

        $pdo->commit(); // Hoàn tất lưu dữ liệu
        unset($_SESSION['cart']); // Xóa giỏ hàng sau khi đặt thành công
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        } // Nếu lỗi thì hủy bỏ toàn bộ lệnh trên
        die("Lỗi đặt hàng: " . $e->getMessage());
    }
}
?>

<div style="padding: 50px; text-align: center; font-family: sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #eee;">
    <h1 style="color: #27ae60;">ĐẶT HÀNG THÀNH CÔNG!</h1>
    <p>Mã đơn hàng của bạn là: <strong>#<?= $order_id ?></strong></p>
    
    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

    <?php if ($payment_method == 'Banking'): ?>
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; text-align: left;">
            <h3 style="margin-top: 0; color: #333;">HƯỚNG DẪN THANH TOÁN</h3>
            <p>Vui lòng chuyển khoản chính xác số tiền: <strong><?= number_format($total) ?> VNĐ</strong></p>
            <p>Nội dung chuyển khoản: <strong>LIBE <?= $order_id ?></strong></p>
            
            <div style="text-align: center; margin: 20px 0;">
                <img src="https://img.vietqr.io/image/TCB-1606080120-compact2.png?amount=<?= $total ?>&addInfo=LIBE%20<?= $order_id ?>&accountName=VUONG%20THI%20DIEU%20LINH" 
                     alt="Mã QR Thanh Toán" style="max-width: 250px; border: 5px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <p style="font-size: 12px; color: #888;">Quét mã bằng ứng dụng Ngân hàng để thanh toán nhanh</p>
            </div>

            <ul style="font-size: 14px; line-height: 1.6; color: #555;">
                <li><strong>Ngân hàng:</strong> Techcombank </li>
                <li><strong>Số tài khoản:</strong> 1606080120</li>
                <li><strong>Chủ tài khoản:</strong> VUONG THI DIEU LINH</li>
            </ul>
        </div>
    <?php else: ?>
        <div style="background: #e8f5e9; padding: 20px; border-radius: 8px;">
            <p>Bạn đã chọn thanh toán khi nhận hàng (COD).</p>
            <p>Vui lòng chuẩn bị sẵn số tiền <strong><?= number_format($total) ?>đ</strong> khi shipper giao tới nhé!</p>
        </div>
    <?php endif; ?>

    <p style="margin-top: 30px;">Chúng tôi sẽ sớm liên hệ với bạn qua SĐT: <strong><?= htmlspecialchars($phone) ?></strong></p>
    
    <div style="margin-top: 30px;">
        <a href="index.php" style="display: inline-block; padding: 12px 25px; background: #000; color: #fff; text-decoration: none; font-weight: bold;">TIẾP TỤC MUA SẮM</a>
    </div>
</div>