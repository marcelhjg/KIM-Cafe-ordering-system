<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>
<?php
$cart = &$_SESSION['cart'];
if (!is_array($cart)) {
    $cart = [];
}
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $productId = intval($_GET['id'] ?? 0);
    if ($action === 'add' && $productId > 0) {
        $stmt = $mysqli->prepare('SELECT id FROM products WHERE id = ?');
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows) {
            $cart[$productId] = ($cart[$productId] ?? 0) + 1;
        }
        $stmt->close();
        header('Location: cart.php');
        exit;
    }
    if ($action === 'remove' && $productId > 0) {
        unset($cart[$productId]);
        header('Location: cart.php');
        exit;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $id = intval($id);
        $qty = intval($qty);
        if ($id > 0) {
            if ($qty > 0) {
                $cart[$id] = $qty;
            } else {
                unset($cart[$id]);
            }
        }
    }
    header('Location: cart.php');
    exit;
}
$items = [];
$total = 0.0;
if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $cart[$row['id']];
        $row['item_total'] = $row['quantity'] * $row['price'];
        $total += $row['item_total'];
        $items[] = $row;
    }
}
?>
<section class="section container cart-section">
    <div class="section-heading">
        <span class="eyebrow">Cart</span>
        <h2>Your cozy order list</h2>
    </div>
    <?php if (!empty($items)): ?>
        <form class="cart-table" method="post" action="cart.php">
            <div class="cart-row header-row">
                <span>Item</span>
                <span>Price</span>
                <span>Qty</span>
                <span>Total</span>
                <span></span>
            </div>
            <?php foreach ($items as $item): ?>
                <div class="cart-row">
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" />
                        <div>
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><?php echo htmlspecialchars($item['category']); ?></p>
                        </div>
                    </div>
                    <span>₱<?php echo number_format($item['price'], 2); ?></span>
                    <span><input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0" /></span>
                    <span>₱<?php echo number_format($item['item_total'], 2); ?></span>
                    <span><a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="button button-small button-light">Remove</a></span>
                </div>
            <?php endforeach; ?>
            <div class="cart-actions">
                <button type="submit" class="button">Update Cart</button>
                <a href="checkout.php" class="button button-alt">Proceed to Checkout</a>
            </div>
        </form>
        <div class="cart-summary">
            <h3>Order Summary</h3>
            <p>Total price</p>
            <strong>₱<?php echo number_format($total, 2); ?></strong>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>Your cart is empty. Browse our menu to add cozy drinks and treats.</p>
            <a href="menu.php" class="button">Shop the Menu</a>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
