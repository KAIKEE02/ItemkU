<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    redirect('/itemku/php/products.php');
}

$productId = intval($_GET['id']);

$productQuery = "SELECT p.*, c.name as category_name FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = $productId";

$result = $conn->query($productQuery);

if ($result->num_rows === 0) {
    redirect('/itemku/php/products.php');
}

$product = $result->fetch_assoc();

$reviewsQuery = "SELECT r.*, u.username FROM reviews r
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.product_id = $productId
    ORDER BY r.created_at DESC";

$reviews = $conn->query($reviewsQuery);

$avgRatingQuery = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE product_id = $productId";
$ratingResult = $conn->query($avgRatingQuery);
$ratingData = $ratingResult->fetch_assoc();
$avgRating = round($ratingData['avg_rating'], 1);
$totalReviews = $ratingData['total_reviews'];

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<main>
    <section class="product-detail">
        <div class="container">
            <div class="product-layout">
                <div class="product-gallery">
                    <img src="https://images.pexels.com/photos/1174746/pexels-photo-1174746.jpeg?auto=compress&cs=tinysrgb&w=800" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="product-details">
                    <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                    <?php if ($totalReviews > 0): ?>
                        <div class="rating-display">
                            <span class="rating-stars"><?php echo str_repeat('⭐', floor($avgRating)); ?></span>
                            <span><?php echo $avgRating; ?> / 5</span>
                            <span>(<?php echo $totalReviews; ?> reviews)</span>
                        </div>
                    <?php endif; ?>

                    <div class="price-section">
                        <span class="price"><?php echo formatPrice($product['price']); ?></span>
                    </div>

                    <div class="product-info-grid">
                        <div class="info-item">
                            <strong>Game:</strong>
                            <span><?php echo htmlspecialchars($product['game_title']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Platform:</strong>
                            <span><?php echo htmlspecialchars($product['platform']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Delivery:</strong>
                            <span><?php echo htmlspecialchars($product['delivery_method']); ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Stock:</strong>
                            <span><?php echo $product['stock']; ?> available</span>
                        </div>
                    </div>

                    <div class="description">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <?php if ($product['stock'] > 0): ?>
                        <form action="/itemku/php/add-to-cart.php" method="POST" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="quantity-selector">
                                <label>Quantity:</label>
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            </div>
                            <button type="submit" class="btn-add-cart">🛒 Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <div class="out-of-stock">
                            <p>Out of Stock</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="reviews-section">
                <h2>Customer Reviews</h2>

                <?php if (isLoggedIn()): ?>
                    <div class="add-review">
                        <h3>Write a Review</h3>
                        <form action="/itemku/php/add-review.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="form-group">
                                <label>Rating:</label>
                                <select name="rating" required>
                                    <option value="">Select rating</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (5 stars)</option>
                                    <option value="4">⭐⭐⭐⭐ (4 stars)</option>
                                    <option value="3">⭐⭐⭐ (3 stars)</option>
                                    <option value="2">⭐⭐ (2 stars)</option>
                                    <option value="1">⭐ (1 star)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Comment:</label>
                                <textarea name="comment" rows="4" placeholder="Share your experience..."></textarea>
                            </div>
                            <button type="submit" class="btn-submit-review">Submit Review</button>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="reviews-list">
                    <?php if ($reviews->num_rows > 0): ?>
                        <?php while ($review = $reviews->fetch_assoc()): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                                    <span class="review-rating"><?php echo str_repeat('⭐', $review['rating']); ?></span>
                                </div>
                                <p class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                                <span class="review-date"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.product-detail {
    padding: 40px 0;
    min-height: 80vh;
}

.product-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 40px;
}

.product-gallery img {
    width: 100%;
    border-radius: 10px;
}

.product-details h1 {
    font-size: 32px;
    margin-bottom: 15px;
    color: #333;
}

.rating-display {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.rating-stars {
    font-size: 20px;
}

.price-section {
    margin: 20px 0;
}

.price {
    font-size: 36px;
    font-weight: bold;
    color: #667eea;
}

.product-info-grid {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin: 20px 0;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
}

.info-item:last-child {
    border-bottom: none;
}

.description {
    margin: 20px 0;
}

.description h3 {
    margin-bottom: 10px;
    color: #667eea;
}

.add-to-cart-form {
    margin-top: 30px;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.quantity-selector input {
    width: 80px;
    padding: 10px;
    border: 2px solid #667eea;
    border-radius: 8px;
    font-size: 16px;
}

.btn-add-cart {
    width: 100%;
    background: #667eea;
    color: white;
    padding: 15px;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-add-cart:hover {
    background: #5568d3;
}

.out-of-stock {
    background: #f8d7da;
    color: #721c24;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
}

.reviews-section {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.reviews-section h2 {
    color: #667eea;
    margin-bottom: 30px;
}

.add-review {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.add-review h3 {
    margin-bottom: 20px;
    color: #333;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

.btn-submit-review {
    background: #667eea;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

.reviews-list {
    margin-top: 30px;
}

.review-item {
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.review-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.review-rating {
    font-size: 18px;
}

.review-comment {
    color: #666;
    margin: 10px 0;
}

.review-date {
    color: #999;
    font-size: 14px;
}

.no-reviews {
    text-align: center;
    color: #666;
    padding: 30px;
}

@media (max-width: 768px) {
    .product-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
