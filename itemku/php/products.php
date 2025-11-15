<?php
require_once 'config.php';

$categoryFilter = isset($_GET['category']) ? intval($_GET['category']) : 0;
$searchQuery = isset($_GET['q']) ? sanitize($_GET['q']) : '';

$whereClause = "WHERE 1=1";

if ($categoryFilter > 0) {
    $whereClause .= " AND p.category_id = $categoryFilter";
}

if (!empty($searchQuery)) {
    $whereClause .= " AND (p.name LIKE '%$searchQuery%' OR p.game_title LIKE '%$searchQuery%' OR p.description LIKE '%$searchQuery%')";
}

$productsQuery = "SELECT p.*, c.name as category_name FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    $whereClause
    ORDER BY p.created_at DESC";

$products = $conn->query($productsQuery);
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

$pageTitle = "All Products";
include 'includes/header.php';
?>

<main>
    <section class="products-page">
        <div class="container">
            <h1 class="page-title">All Products</h1>

            <div class="filters-section">
                <div class="filter-group">
                    <label>Filter by Category:</label>
                    <select id="categoryFilter" onchange="filterCategory(this.value)">
                        <option value="0">All Categories</option>
                        <?php while ($category = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo $categoryFilter == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <?php if (!empty($searchQuery)): ?>
                    <p class="search-info">Search results for: <strong><?php echo htmlspecialchars($searchQuery); ?></strong></p>
                <?php endif; ?>
            </div>

            <?php if ($products->num_rows > 0): ?>
                <div class="products-grid">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <div class="product-card">
                            <?php if ($product['is_featured']): ?>
                                <div class="product-badge">Featured</div>
                            <?php endif; ?>
                            <div class="product-image">
                                <img src="https://images.pexels.com/photos/1174746/pexels-photo-1174746.jpeg?auto=compress&cs=tinysrgb&w=400" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-game"><?php echo htmlspecialchars($product['game_title']); ?></p>
                                <p class="product-stock">Stock: <?php echo $product['stock']; ?></p>
                                <div class="product-footer">
                                    <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                    <a href="/itemku/php/product-detail.php?id=<?php echo $product['id']; ?>" class="btn-view">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-products">
                    <p>No products found.</p>
                    <a href="/itemku/php/products.php" class="btn-primary">View All Products</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
.products-page {
    padding: 40px 0;
    min-height: 80vh;
}

.page-title {
    text-align: center;
    font-size: 42px;
    color: white;
    margin-bottom: 30px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.filters-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 15px;
}

.filter-group label {
    font-weight: 600;
    color: #333;
}

.filter-group select {
    padding: 10px 15px;
    border: 2px solid #667eea;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
}

.search-info {
    margin-top: 15px;
    color: #666;
}

.product-stock {
    color: #666;
    font-size: 14px;
    margin-bottom: 10px;
}

.no-products {
    text-align: center;
    background: white;
    padding: 60px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.no-products p {
    font-size: 20px;
    color: #666;
    margin-bottom: 20px;
}
</style>

<script>
function filterCategory(categoryId) {
    const urlParams = new URLSearchParams(window.location.search);
    if (categoryId > 0) {
        urlParams.set('category', categoryId);
    } else {
        urlParams.delete('category');
    }
    window.location.search = urlParams.toString();
}
</script>

<?php include 'includes/footer.php'; ?>
