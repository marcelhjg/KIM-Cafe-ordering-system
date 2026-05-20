<?php include '../includes/db.php'; ?>
<?php include 'header.php'; ?>
<?php
$orders = $mysqli->query('SELECT * FROM orders ORDER BY created_at DESC');
?>
<section class="admin-section">
    <div class="section-heading">
        <span class="eyebrow">Orders</span>
        <h2>Recent customer orders</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Name</th>
                    <th>Payment</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                        <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                        <td><button class="button button-small" type="button" onclick="toggleDetails(<?php echo $order['id']; ?>)">View</button></td>
                    </tr>
                    <tr class="order-details" id="order-<?php echo $order['id']; ?>">
                        <td colspan="6">
                            <div class="order-items">
                                <?php $items = json_decode($order['order_items'], true); ?>
                                <?php foreach ($items as $item): ?>
                                    <div class="order-item-row">
                                        <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['qty']; ?></span>
                                        <span>₱<?php echo number_format($item['total'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'footer.php'; ?>
