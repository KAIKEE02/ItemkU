<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

$userId = $_SESSION['user_id'];

$cartQuery = "SELECT c.*, p.name, p.price, p.stock FROM cart c
    LEFT JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $userId";

$cartItems = $conn->query($cartQuery);

if ($cartItems->num_rows === 0) {
    redirect('/itemku/php/cart.php');
}

$total = 0;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethod = sanitize($_POST['payment_method']);
    $shippingAddress = sanitize($_POST['shipping_address']);
    $notes = sanitize($_POST['notes']);

    if (empty($paymentMethod) || empty($shippingAddress)) {
        $errors[] = "Payment method and shipping address are required";
    }

    if (empty($errors)) {
        $conn->begin_transaction();

        try {
            $orderQuery = "INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, notes)
                          VALUES ($userId, 0, '$paymentMethod', '$shippingAddress', '$notes')";

            if ($conn->query($orderQuery)) {
                $orderId = $conn->insert_id;
                $orderTotal = 0;

                $cartItems->data_seek(0);

                while ($item = $cartItems->fetch_assoc()) {
                    $productId = $item['product_id'];
                    $quantity = $item['quantity'];
                    $price = $item['price'];
                    $subtotal = $price * $quantity;
                    $orderTotal += $subtotal;

                    if ($item['stock'] < $quantity) {
                        throw new Exception("Insufficient stock for " . $item['name']);
                    }

                    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price)
                                 VALUES ($orderId, $productId, $quantity, $price)");

                    $conn->query("UPDATE products SET stock = stock - $quantity WHERE id = $productId");
                }

                $conn->query("UPDATE orders SET total_amount = $orderTotal WHERE id = $orderId");

                $conn->query("DELETE FROM cart WHERE user_id = $userId");

                $conn->commit();

                $_SESSION['success_message'] = "Order placed successfully! Order ID: #$orderId";
                redirect('/itemku/php/orders.php');
            } else {
                throw new Exception("Failed to create order");
            }
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = $e->getMessage();
        }
    }
}

$user = getCurrentUser();

$pageTitle = "Checkout";
include 'includes/header.php';
?>

<main>
    <section class="checkout-page">
        <div class="container">
            <h1 class="page-title">Checkout</h1>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="checkout-layout">
                <div class="checkout-form">
                    <form method="POST" action="">
                        <div class="form-section">
                            <h2>Shipping Information</h2>

                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Shipping Address *</label>
                                <textarea name="shipping_address" rows="4" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Order Notes</label>
                                <textarea name="notes" rows="3" placeholder="Additional notes for your order..."></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h2>Payment Method</h2>

                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank_transfer" required>
                                    <span>🏦 Bank Transfer</span>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="e_wallet" required>
                                    <span>📱 E-Wallet (OVO/GoPay/Dana)</span>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="credit_card" required>
                                    <span>💳 Credit/Debit Card</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn-place-order">Place Order</button>
                    </form>
                </div>

                <div class="order-summary">
                    <h2>Order Summary</h2>

                    <div class="summary-items">
                        <?php
                        $cartItems->data_seek(0);
                        while ($item = $cartItems->fetch_assoc()):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <div class="summary-item">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    <p>Qty: <?php echo $item['quantity']; ?></p>
                                </div>
                                <span><?php echo formatPrice($subtotal); ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <div class="summary-total">
                        <span>Total:</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.checkout-page {
    padding: 40px 0;
    min-height: 80vh;
}

.error-box {
    background: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

.checkout-form {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.form-section {
    margin-bottom: 40px;
}

.form-section h2 {
    color: #667eea;
    margin-bottom: 20px;
    font-size: 24px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

.form-group input[readonly] {
    background: #f5f5f5;
    cursor: not-allowed;
}

.payment-options {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-option {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 2px solid #ddd;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-option:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.payment-option input[type="radio"] {
    margin-right: 15px;
    width: 20px;
    height: 20px;
}

.payment-option span {
    font-size: 16px;
    font-weight: 500;
}

.btn-place-order {
    width: 100%;
    background: #667eea;
    color: white;
    padding: 18px;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-place-order:hover {
    background: #5568d3;
}

.order-summary {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    height: fit-content;
    position: sticky;
    top: 100px;
}

.order-summary h2 {
    color: #667eea;
    margin-bottom: 20px;
    font-size: 24px;
}

.summary-items {
    margin-bottom: 20px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.summary-item p {
    color: #666;
    font-size: 14px;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    padding: 20px 0;
    border-top: 2px solid #667eea;
    font-size: 24px;
    font-weight: bold;
    color: #667eea;
}

@media (max-width: 768px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
