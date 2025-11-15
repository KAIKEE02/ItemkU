<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

$userId = $_SESSION['user_id'];

$cartQuery = "SELECT c.*, p.name, p.price, p.stock, p.image, p.game_title
    FROM cart c
    LEFT JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $userId";

$cartItems = $conn->query($cartQuery);

$total = 0;

$pageTitle = "Shopping Cart";
include 'includes/header.php';
?>

<main>
    <section class="cart-page">
        <div class="container">
            <h1 class="page-title">Shopping Cart</h1>

            <?php if ($cartItems->num_rows > 0): ?>
                <div class="cart-layout">
                    <div class="cart-items">
                        <?php while ($item = $cartItems->fetch_assoc()):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <div class="cart-item">
                                <div class="item-image">
                                    <img src="https://images.pexels.com/photos/1174746/pexels-photo-1174746.jpeg?auto=compress&cs=tinysrgb&w=200" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="item-game"><?php echo htmlspecialchars($item['game_title']); ?></p>
                                    <p class="item-price"><?php echo formatPrice($item['price']); ?> each</p>
                                </div>
                                <div class="item-quantity">
                                    <form action="/itemku/php/update-cart.php" method="POST" class="quantity-form">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" onchange="this.form.submit()">
                                    </form>
                                </div>
                                <div class="item-subtotal">
                                    <p><?php echo formatPrice($subtotal); ?></p>
                                </div>
                                <div class="item-remove">
                                    <form action="/itemku/php/remove-from-cart.php" method="POST">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn-remove">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <div class="cart-summary">
                        <h2>Order Summary</h2>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                        <a href="/itemku/php/checkout.php" class="btn-checkout">Proceed to Checkout</a>
                        <a href="/itemku/php/products.php" class="btn-continue">Continue Shopping</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <p>🛒</p>
                    <h2>Your cart is empty</h2>
                    <p>Add some products to your cart and they will appear here.</p>
                    <a href="/itemku/php/products.php" class="btn-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
.cart-page {
    padding: 40px 0;
    min-height: 80vh;
}

.page-title {
    text-align: center;
    font-size: 42px;
    color: white;
    margin-bottom: 40px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.cart-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

.cart-items {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.cart-item {
    display: grid;
    grid-template-columns: 100px 2fr 120px 120px 60px;
    gap: 20px;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.cart-item:last-child {
    border-bottom: none;
}

.item-image img {
    width: 100%;
    border-radius: 8px;
}

.item-details h3 {
    font-size: 18px;
    margin-bottom: 5px;
    color: #333;
}

.item-game {
    color: #666;
    font-size: 14px;
    margin-bottom: 5px;
}

.item-price {
    color: #667eea;
    font-weight: bold;
}

.quantity-form input {
    width: 80px;
    padding: 8px;
    border: 2px solid #667eea;
    border-radius: 8px;
    text-align: center;
    font-size: 16px;
}

.item-subtotal p {
    font-size: 18px;
    font-weight: bold;
    color: #667eea;
}

.btn-remove {
    background: #ff4757;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 18px;
}

.btn-remove:hover {
    background: #e63946;
}

.cart-summary {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    height: fit-content;
    position: sticky;
    top: 100px;
}

.cart-summary h2 {
    color: #667eea;
    margin-bottom: 20px;
    font-size: 24px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.summary-row.total {
    font-size: 20px;
    font-weight: bold;
    color: #667eea;
    border-top: 2px solid #667eea;
    border-bottom: none;
    margin-top: 10px;
}

.btn-checkout {
    display: block;
    background: #667eea;
    color: white;
    text-align: center;
    padding: 15px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 20px;
    transition: background 0.3s;
}

.btn-checkout:hover {
    background: #5568d3;
}

.btn-continue {
    display: block;
    background: transparent;
    color: #667eea;
    text-align: center;
    padding: 15px;
    border: 2px solid #667eea;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 10px;
    transition: all 0.3s;
}

.btn-continue:hover {
    background: #667eea;
    color: white;
}

.empty-cart {
    background: white;
    padding: 80px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.empty-cart > p:first-child {
    font-size: 80px;
    margin-bottom: 20px;
}

.empty-cart h2 {
    font-size: 32px;
    color: #333;
    margin-bottom: 15px;
}

.empty-cart p {
    color: #666;
    margin-bottom: 30px;
}

@media (max-width: 768px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }

    .cart-item {
        grid-template-columns: 1fr;
        gap: 10px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
