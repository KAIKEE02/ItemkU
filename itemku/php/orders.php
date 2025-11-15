<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

$userId = $_SESSION['user_id'];

$ordersQuery = "SELECT * FROM orders WHERE user_id = $userId ORDER BY created_at DESC";
$orders = $conn->query($ordersQuery);

$pageTitle = "My Orders";
include 'includes/header.php';
?>

<main>
    <section class="orders-page">
        <div class="container">
            <h1 class="page-title">My Orders</h1>

            <?php if ($orders->num_rows > 0): ?>
                <div class="orders-list">
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <h3>Order #<?php echo $order['id']; ?></h3>
                                    <p class="order-date"><?php echo date('F d, Y h:i A', strtotime($order['created_at'])); ?></p>
                                </div>
                                <span class="order-status status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>

                            <div class="order-details">
                                <div class="detail-row">
                                    <strong>Payment Method:</strong>
                                    <span><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></span>
                                </div>
                                <div class="detail-row">
                                    <strong>Total Amount:</strong>
                                    <span class="order-total"><?php echo formatPrice($order['total_amount']); ?></span>
                                </div>
                            </div>

                            <div class="order-items">
                                <?php
                                $orderItemsQuery = "SELECT oi.*, p.name, p.game_title FROM order_items oi
                                    LEFT JOIN products p ON oi.product_id = p.id
                                    WHERE oi.order_id = {$order['id']}";
                                $orderItems = $conn->query($orderItemsQuery);

                                while ($item = $orderItems->fetch_assoc()):
                                ?>
                                    <div class="order-item">
                                        <div>
                                            <p class="item-name"><?php echo htmlspecialchars($item['name']); ?></p>
                                            <p class="item-game"><?php echo htmlspecialchars($item['game_title']); ?></p>
                                        </div>
                                        <div>
                                            <p>Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?></p>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>

                            <?php if (!empty($order['notes'])): ?>
                                <div class="order-notes">
                                    <strong>Notes:</strong>
                                    <p><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-orders">
                    <p>📦</p>
                    <h2>No orders yet</h2>
                    <p>Start shopping to see your orders here.</p>
                    <a href="/itemku/php/products.php" class="btn-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
.orders-page {
    padding: 40px 0;
    min-height: 80vh;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.order-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
    margin-bottom: 20px;
}

.order-header h3 {
    color: #667eea;
    font-size: 24px;
    margin-bottom: 5px;
}

.order-date {
    color: #666;
    font-size: 14px;
}

.order-status {
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cfe2ff;
    color: #084298;
}

.status-completed {
    background: #d1e7dd;
    color: #0a3622;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.order-details {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
}

.order-total {
    color: #667eea;
    font-size: 20px;
    font-weight: bold;
}

.order-items {
    margin: 20px 0;
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 10px;
}

.item-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.item-game {
    color: #666;
    font-size: 14px;
}

.order-notes {
    background: #f0f4ff;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
}

.order-notes strong {
    color: #667eea;
}

.order-notes p {
    margin-top: 8px;
    color: #666;
}

.no-orders {
    background: white;
    padding: 80px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.no-orders > p:first-child {
    font-size: 80px;
    margin-bottom: 20px;
}

.no-orders h2 {
    font-size: 32px;
    color: #333;
    margin-bottom: 15px;
}

.no-orders p {
    color: #666;
    margin-bottom: 30px;
}
</style>

<?php include 'includes/footer.php'; ?>
