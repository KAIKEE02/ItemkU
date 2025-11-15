<?php
require_once 'config.php';

$searchQuery = isset($_GET['q']) ? sanitize($_GET['q']) : '';

if (empty($searchQuery)) {
    redirect('/itemku/php/products.php');
}

$productsQuery = "SELECT p.*, c.name as category_name FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.name LIKE '%$searchQuery%'
       OR p.game_title LIKE '%$searchQuery%'
       OR p.description LIKE '%$searchQuery%'
       OR c.name LIKE '%$searchQuery%'
    ORDER BY p.is_featured DESC, p.created_at DESC";

$products = $conn->query($productsQuery);

$pageTitle = "Search Results";
include 'includes/header.php';
?>

<main>
    <section class="search-results-page">
        <div class="container">
            <h1 class="page-title">Search Results</h1>
            <p class="search-query">Showing results for: <strong><?php echo htmlspecialchars($searchQuery); ?></strong></p>

            <?php if ($products->num_rows > 0): ?>
                <p class="results-count"><?php echo $products->num_rows; ?> product(s) found</p>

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
                                <div class="product-footer">
                                    <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                    <a href="/itemku/php/product-detail.php?id=<?php echo $product['id']; ?>" class="btn-view">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <p>🔍</p>
                    <h2>No products found</h2>
                    <p>Try searching with different keywords</p>
                    <a href="/itemku/php/products.php" class="btn-primary">View All Products</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
.search-results-page {
    padding: 40px 0;
    min-height: 80vh;
}

.search-query {
    text-align: center;
    color: white;
    font-size: 18px;
    margin-bottom: 10px;
}

.results-count {
    text-align: center;
    color: white;
    margin-bottom: 30px;
    background: rgba(255, 255, 255, 0.2);
    padding: 10px;
    border-radius: 20px;
    display: inline-block;
    width: auto;
    margin-left: auto;
    margin-right: auto;
    display: block;
    width: fit-content;
}

.no-results {
    background: white;
    padding: 80px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.no-results > p:first-child {
    font-size: 80px;
    margin-bottom: 20px;
}

.no-results h2 {
    font-size: 32px;
    color: #333;
    margin-bottom: 15px;
}

.no-results p {
    color: #666;
    margin-bottom: 30px;
}
</style>

<?php include 'includes/footer.php'; ?>
