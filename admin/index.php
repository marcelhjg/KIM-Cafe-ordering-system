<?php include '../includes/db.php'; ?>
<?php include 'header.php'; ?>
<?php
$categories = ['Hot Coffee', 'Iced Coffee', 'Matcha', 'Pastries', 'Desserts', 'Meals'];
$editProduct = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'Hot Coffee');
    $price = floatval($_POST['price'] ?? 0);
    $imageUrl = trim($_POST['image_url'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $productId = intval($_POST['product_id'] ?? 0);
    if ($productId > 0) {
        $stmt = $mysqli->prepare('UPDATE products SET name = ?, category = ?, price = ?, image_url = ?, description = ? WHERE id = ?');
        $stmt->bind_param('ssdssi', $name, $category, $price, $imageUrl, $description, $productId);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $mysqli->prepare('INSERT INTO products (name, category, price, image_url, description) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssdss', $name, $category, $price, $imageUrl, $description);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: index.php');
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php');
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $editProduct = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
$products = $mysqli->query('SELECT * FROM products ORDER BY category, name');
$orderCount = $mysqli->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'];
?>
<section class="admin-card-grid">
    <article class="admin-card">
        <h3>Products</h3>
        <p>Manage café menu items for the customer site.</p>
    </article>
    <article class="admin-card">
        <h3>Orders</h3>
        <p>There are <?php echo $orderCount; ?> total orders placed.</p>
    </article>
</section>
<section class="admin-section">
    <div class="section-heading">
        <span class="eyebrow">Product Manager</span>
        <h2><?php echo $editProduct ? 'Edit Product' : 'Add Product'; ?></h2>
    </div>
    <form class="product-form" method="post" action="index.php">
        <input type="hidden" name="product_id" value="<?php echo $editProduct['id'] ?? 0; ?>" />
        <div class="form-grid">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($editProduct['name'] ?? ''); ?>" />
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category; ?>" <?php echo isset($editProduct['category']) && $editProduct['category'] === $category ? 'selected' : ''; ?>><?php echo $category; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" required value="<?php echo htmlspecialchars($editProduct['price'] ?? ''); ?>" />
            </div>
            <div class="form-group">
                <label for="image_url">Image URL</label>
                <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($editProduct['image_url'] ?? ''); ?>" />
            </div>
            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($editProduct['description'] ?? ''); ?></textarea>
            </div>
        </div>
        <button type="submit" class="button"><?php echo $editProduct ? 'Update Product' : 'Add Product'; ?></button>
    </form>
</section>
<section class="admin-section">
    <div class="section-heading">
        <span class="eyebrow">Product List</span>
        <h2>Current Menu Items</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($product = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td>₱<?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <a href="index.php?action=edit&id=<?php echo $product['id']; ?>" class="button button-small">Edit</a>
                            <a href="index.php?action=delete&id=<?php echo $product['id']; ?>" class="button button-small button-light">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'footer.php'; ?>
