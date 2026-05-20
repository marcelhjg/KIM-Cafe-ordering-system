<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>
<?php
$cart = $_SESSION['cart'] ?? [];
$items = [];
$totalPrice = 0.0;
if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $qty = $cart[$row['id']];
        $row['quantity'] = $qty;
        $row['item_total'] = $qty * $row['price'];
        $totalPrice += $row['item_total'];
        $items[] = $row;
    }
}
$orderSuccess = false;
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($items)) {
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? 'Cash');
    if ($customerName === '') {
        $message = 'Please enter your name.';
    } else {
        $orderItems = [];
        foreach ($items as $item) {
            $orderItems[] = [
                'name' => $item['name'],
                'qty' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['item_total']
            ];
        }
        $itemsJson = json_encode($orderItems, JSON_UNESCAPED_UNICODE);
        $stmt = $mysqli->prepare('INSERT INTO orders (customer_name, customer_phone, payment_method, total_price, order_items) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssds', $customerName, $customerPhone, $paymentMethod, $totalPrice, $itemsJson);
        if ($stmt->execute()) {
            $orderSuccess = true;
            $_SESSION['cart'] = [];
        } else {
            $message = 'Unable to place your order. Please try again.';
        }
        $stmt->close();
    }
}
?>
<section class="section container checkout-section">
    <div class="section-heading">
        <span class="eyebrow">Checkout</span>
        <h2>Complete your order</h2>
    </div>
    <?php if ($orderSuccess): ?>
        <div class="success-card">
            <h3>Thank you for your order!</h3>
            <p>Your order has been placed successfully. We will prepare your items shortly.</p>
            <a href="index.php" class="button">Back to Home</a>
        </div>
    <?php elseif (empty($items)): ?>
        <div class="empty-state">
            <p>Your cart is empty. Add items from the menu before checking out.</p>
            <a href="menu.php" class="button">Browse Menu</a>
        </div>
    <?php else: ?>
        <?php if ($message): ?>
            <div class="alert"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <div class="checkout-grid">
            <form class="checkout-form" method="post" action="checkout.php">
                <div class="form-group">
                    <label for="customer_name">Name</label>
                    <input type="text" id="customer_name" name="customer_name" required />
                </div>
                <div class="form-group">
                    <label for="customer_phone">Phone</label>
                    <input type="text" id="customer_phone" name="customer_phone" placeholder="09xx xxx xxxx" />
                </div>
                <div class="form-group">
                    <label>Payment Method</label>
                    <div class="radio-group">
                        <label><input type="radio" name="payment_method" value="Cash" checked /> Cash</label>
                        <label><input type="radio" name="payment_method" value="Card" /> Card</label>
                        <label><input type="radio" name="payment_method" value="GCash" /> GCash</label>
                    </div>
                </div>
                <button type="submit" class="button">Place Order</button>
            </form>
            <div class="order-summary">
                <h3>Order summary</h3>
                <div class="summary-list">
                    <?php foreach ($items as $item): ?>
                        <div class="summary-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                            <span>₱<?php echo number_format($item['item_total'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <strong>₱<?php echo number_format($totalPrice, 2); ?></strong>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
