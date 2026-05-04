<?php 
require_once '../config/database.php'; 
// Cập nhật trạng thái đơn hàng khi bấm nút
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $order_id]);
}

//lấy dữ liệu từ bảng orders
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
?>
<div class="main-content" style="margin-left: 270px; padding: 20px;">
    <h2>QUẢN LÝ ĐƠN HÀNG</h2>
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <tr style="background: #f4f4f4;">
            <th>ID</th>
            <th>Khách hàng</th>
            <th>SĐT / Địa chỉ</th>
            <th>Tổng tiền</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= $o['customer_phone'] ?> <br> <small><?= htmlspecialchars($o['customer_address']) ?></small></td>
            <td><?= number_format($o['total_amount']) ?>đ</td>
            <td><?= $o['created_at'] ?></td>
            <td>
                <span style="padding: 5px; background: #eee; border-radius: 4px;"><?= $o['status'] ?></span>
            </td>
            <td>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                    <select name="status">
                        <option value="Chờ duyệt">Chờ duyệt</option>
                        <option value="Đang giao">Đang giao</option>
                        <option value="Đã giao">Đã giao</option>
                        <option value="Đã hủy">Hủy đơn</option>
                    </select>
                    <button type="submit" name="update_status">Lưu</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
