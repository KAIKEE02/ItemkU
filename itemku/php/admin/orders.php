<?php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/itemku/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $orderId = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);

    $conn->query("UPDATE orders SET status = '$status' WHERE id = $orderId");
    $_SESSION['success_message'] = "Order status updated successfully";
    redirect('/itemku/php/admin/orders.php');
}

$orders = $conn->query("SELECT o.*, u.username FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC");

$pageTitle = "Manage Orders";
include '../includes/header.php';
?>

<main>
    <section class="admin-orders">
        <div class="container">
            <h1 class="page-title">Manage Orders</h1>

            <div class="admin-nav">
                <a href="/itemku/php/admin/dashboard.php">Dashboard</a>
                <a href="/itemku/php/admin/products.php">Manage Products</a>
                <a href="/itemku/php/admin/orders.php" class="active">Manage Orders</a>
                <a href="/itemku/php/admin/categories.php">Manage Categories</a>
                <a href="/itemku/php/admin/users.php">Manage Users</a>
            </div>

            <div class="content-box">
                <h2>All Orders</h2>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                                    <td><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></td>
                                    <td>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" class="status-select status-<?php echo $order['status']; ?>">
                                                <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="/itemku/php/admin/order-detail.php?id=<?php echo $order['id']; ?>" class="btn-action">View Details</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.admin-orders {
    padding: 40px 0;
    min-height: 80vh;
}

.admin-nav {
    background: white;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    display: flex;
    gap: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.admin-nav a {
    padding: 10px 20px;
    text-decoration: none;
    color: #333;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
}

.admin-nav a:hover,
.admin-nav a.active {
    background: #667eea;
    color: white;
}

.status-select {
    padding: 6px 12px;
    border-radius: 12px;
    border: none;
    font-weight: bold;
    font-size: 12px;
    cursor: pointer;
}

.status-select.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-select.status-processing {
    background: #cfe2ff;
    color: #084298;
}

.status-select.status-completed {
    background: #d1e7dd;
    color: #0a3622;
}

.status-select.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}
</style>

<?php include '../includes/footer.php'; ?>
