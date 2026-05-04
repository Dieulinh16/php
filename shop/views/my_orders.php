<div style="padding: 50px 10%;">
    <h2>TRA CỨU ĐƠN HÀNG</h2>
    <form method="GET" action="index.php">
        <input type="hidden" name="view" value="my_orders">
        <input type="text" name="phone" placeholder="Nhập số điện thoại để xem đơn" required 
               style="padding: 10px; width: 250px; border: 1px solid #ddd;">
        <button type="submit" style="padding: 10px 20px; background: #000; color: #fff; border: none; cursor: pointer;">TÌM KIẾM</button>
    </form>

    <?php 
    if (isset($_GET['phone'])): 
        $phone = $_GET['phone'];
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_phone = ? ORDER BY created_at DESC");
        $stmt->execute([$phone]);
        $my_orders = $stmt->fetchAll();
    ?>
        <h3 style="margin-top: 40px;">Lịch sử mua hàng cho SĐT: <?= htmlspecialchars($phone) ?></h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr style="background: #f9f9f9; text-align: left;">
                <th style="padding: 15px;">Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
            </tr>
            <?php foreach ($my_orders as $o): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">#<?= $o['id'] ?></td>
                <td><?= $o['created_at'] ?></td>
                <td><?= number_format($o['total_amount']) ?>đ</td>
                <td><?= $o['payment_method'] ?></td>
                <td>
                    <strong style="color: <?= $o['status'] == 'Đã giao' ? 'green' : 'orange' ?>;">
                        <?= $o['status'] ?>
                    </strong>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>