<?php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/itemku/index.php');
}

$products = $conn->query("SELECT p.*, c.name as category_name FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC");

$pageTitle = "Manage Products";
include '../includes/header.php';
?>

<main>
    <section class="admin-products">
        <div class="container">
            <h1 class="page-title">Manage Products</h1>

            <div class="admin-nav">
                <a href="/itemku/php/admin/dashboard.php">Dashboard</a>
                <a href="/itemku/php/admin/products.php" class="active">Manage Products</a>
                <a href="/itemku/php/admin/orders.php">Manage Orders</a>
                <a href="/itemku/php/admin/categories.php">Manage Categories</a>
                <a href="/itemku/php/admin/users.php">Manage Users</a>
            </div>

            <div class="content-box">
                <div class="content-header">
                    <h2>All Products</h2>
                    <a href="/itemku/php/admin/add-product.php" class="btn-add">➕ Add New Product</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Game</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = $products->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['game_title']); ?></td>
                                    <td><?php echo formatPrice($product['price']); ?></td>
                                    <td><?php echo $product['stock']; ?></td>
                                    <td><?php echo $product['is_featured'] ? '⭐' : '—'; ?></td>
                                    <td>
                                        <a href="/itemku/php/admin/edit-product.php?id=<?php echo $product['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="/itemku/php/admin/delete-product.php?id=<?php echo $product['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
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
.admin-products {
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


.content-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.content-header h2 {
    color: #667eea;
}

.btn-add {
    background: #28a745;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}

.btn-add:hover {
    background: #218838;
}

.btn-edit {
    background: #ffc107;
    color: #333;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    margin-right: 5px;
}

.btn-edit:hover {
    background: #e0a800;
}

.btn-delete {
    background: #dc3545;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}

.btn-delete:hover {
    background: #c82333;
}
</style>

<?php include '../includes/footer.php'; ?>
