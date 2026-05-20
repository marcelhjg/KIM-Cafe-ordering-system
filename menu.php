<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>
<?php
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';
$params = [];
$sql = "SELECT * FROM products WHERE 1=1";
if ($search !== '') {
    $sql .= " AND (name LIKE CONCAT('%', ?, '%') OR category LIKE CONCAT('%', ?, '%'))";
    $params[] = $search;
    $params[] = $search;
}
if ($category !== '' && $category !== 'All') {
    $sql .= " AND category = ?";
    $params[] = $category;
}
$stmt = $mysqli->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $products = $stmt->get_result();
    $stmt->close();
} else {
    $products = [];
}
$categories = ['All', 'Hot Coffee', 'Iced Coffee', 'Matcha', 'Pastries', 'Desserts', 'Meals'];
?>
<section class="section container menu-top">
    <div class="section-heading">
        <span class="eyebrow">Menu</span>
        <h2>Find your next favorite café treat.</h2>
    </div>
    <form class="search-form" method="get" action="menu.php">
        <input type="text" name="search" placeholder="Search drinks or pastries..." value="<?php echo htmlspecialchars($search); ?>" />
        <select name="category">
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat; ?>" <?php echo $cat === $category ? 'selected' : ''; ?>><?php echo $cat; ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
    </form>
</section>
<section class="section container product-grid">
    <?php if ($products && $products->num_rows > 0): ?>
        <?php while ($item = $products->fetch_assoc()): ?>
            <article class="product-card">
                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" />
                <div class="product-copy">
                    <small><?php echo htmlspecialchars($item['category']); ?></small>
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <span class="price">₱<?php echo number_format($item['price'], 2); ?></span>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <a href="cart.php?action=add&id=<?php echo $item['id']; ?>" class="button button-small">Add to Cart</a>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-state">
            <p>No menu items found. Try another search or category.</p>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
