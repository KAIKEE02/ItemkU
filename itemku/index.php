<?php
require_once 'php/config.php';

$featuredProducts = $conn->query("SELECT p.*, c.name as category_name FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.is_featured = 1
    ORDER BY p.created_at DESC
    LIMIT 8");

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

include 'php/includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Welcome to ItemKu</h1>
                <p>Your One-Stop Shop for Gaming Products</p>
                <p class="hero-subtitle">Buy game currencies, items, accounts, and more at the best prices!</p>
                <a href="/itemku/php/products.php" class="btn-primary">Browse All Products</a>
            </div>
        </div>
    </section>

    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Shop by Category</h2>
            <div class="categories-grid">
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <a href="/itemku/php/products.php?category=<?php echo $category['id']; ?>" class="category-card">
                        <div class="category-icon">🎯</div>
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="featured-products">
        <div class="container">
            <h2 class="section-title">Featured Products</h2>
            <div class="products-grid">
                <?php while ($product = $featuredProducts->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-badge">Featured</div>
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
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose ItemKu?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Instant Delivery</h3>
                    <p>Get your products delivered instantly after payment confirmation</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure Payment</h3>
                    <p>Multiple secure payment methods to choose from</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Best Prices</h3>
                    <p>Competitive prices with regular discounts and promotions</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎧</div>
                    <h3>24/7 Support</h3>
                    <p>Customer support available round the clock</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'php/includes/footer.php'; ?>
