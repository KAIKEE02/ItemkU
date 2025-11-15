<?php
require_once '../config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/itemku/index.php');
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $categoryId = intval($_POST['category_id']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $gameTitle = sanitize($_POST['game_title']);
    $platform = sanitize($_POST['platform']);
    $deliveryMethod = sanitize($_POST['delivery_method']);
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($name) || empty($categoryId) || $price <= 0) {
        $errors[] = "Please fill all required fields";
    }

    if (empty($errors)) {
        $query = "INSERT INTO products (category_id, name, description, price, stock, game_title, platform, delivery_method, is_featured)
                 VALUES ($categoryId, '$name', '$description', $price, $stock, '$gameTitle', '$platform', '$deliveryMethod', $isFeatured)";

        if ($conn->query($query)) {
            $_SESSION['success_message'] = "Product added successfully";
            redirect('/itemku/php/admin/products.php');
        } else {
            $errors[] = "Failed to add product";
        }
    }
}

$pageTitle = "Add Product";
include '../includes/header.php';
?>

<main>
    <section class="admin-add-product">
        <div class="container">
            <h1 class="page-title">Add New Product</h1>

            <div class="admin-nav">
                <a href="/itemku/php/admin/dashboard.php">Dashboard</a>
                <a href="/itemku/php/admin/products.php" class="active">Manage Products</a>
                <a href="/itemku/php/admin/orders.php">Manage Orders</a>
                <a href="/itemku/php/admin/categories.php">Manage Categories</a>
                <a href="/itemku/php/admin/users.php">Manage Users</a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="form-box">
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Product Name *</label>
                            <input type="text" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category_id" required>
                                <option value="">Select Category</option>
                                <?php while ($category = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Price *</label>
                            <input type="number" name="price" step="0.01" min="0" required value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label>Stock *</label>
                            <input type="number" name="stock" min="0" required value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : '0'; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Game Title</label>
                            <input type="text" name="game_title" value="<?php echo isset($_POST['game_title']) ? htmlspecialchars($_POST['game_title']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label>Platform</label>
                            <input type="text" name="platform" value="<?php echo isset($_POST['platform']) ? htmlspecialchars($_POST['platform']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Delivery Method</label>
                        <input type="text" name="delivery_method" value="<?php echo isset($_POST['delivery_method']) ? htmlspecialchars($_POST['delivery_method']) : ''; ?>">
                    </div>

                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="is_featured" value="1">
                            Featured Product
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Add Product</button>
                        <a href="/itemku/php/admin/products.php" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
.admin-add-product {
    padding: 40px 0;
    min-height: 80vh;
}

.form-box {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin: 0 auto;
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


.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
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
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 10px;
}

.checkbox-group input[type="checkbox"] {
    width: auto;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn-submit {
    background: #667eea;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    font-size: 16px;
}

.btn-submit:hover {
    background: #5568d3;
}

.btn-cancel {
    background: #6c757d;
    color: white;
    padding: 12px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}

.btn-cancel:hover {
    background: #5a6268;
}
</style>

<?php include '../includes/footer.php'; ?>
