<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME . ' - Gaming Products Marketplace'; ?></title>
    <link rel="stylesheet" href="/itemku/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="/itemku/index.php" class="logo">
                    <span class="logo-icon">🎮</span>
                    <span class="logo-text">ItemKu</span>
                </a>

                <div class="search-bar">
                    <form action="/itemku/php/search.php" method="GET">
                        <input type="text" name="q" placeholder="Search for games, items, currencies..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                        <button type="submit">🔍</button>
                    </form>
                </div>

                <div class="nav-links">
                    <a href="/itemku/index.php">Home</a>
                    <a href="/itemku/php/products.php">Products</a>

                    <?php if (isLoggedIn()): ?>
                        <a href="/itemku/php/cart.php" class="cart-link">
                            🛒 Cart
                            <?php
                            $cartCount = getCartCount();
                            if ($cartCount > 0):
                            ?>
                                <span class="cart-badge"><?php echo $cartCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="/itemku/php/orders.php">Orders</a>

                        <?php if (isAdmin()): ?>
                            <a href="/itemku/php/admin/dashboard.php" class="admin-link">Admin</a>
                        <?php endif; ?>

                      <div class="user-menu">
                           <span class="user-toggle">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                         <div class="dropdown">
                               <a href="/itemku/php/profile.php">Profile</a>
                              <a href="/itemku/php/logout.php">Logout</a>
                        </div>
                    </div>

                    <?php else: ?>
                        <a href="/itemku/php/login.php" class="btn-login">Login</a>
                        <a href="/itemku/php/register.php" class="btn-register">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php
                echo htmlspecialchars($_SESSION['success_message']);
                unset($_SESSION['success_message']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <?php
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
            ?>
        </div>
    <?php endif; ?>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const userMenu = document.querySelector('.user-menu');
    const toggle = userMenu.querySelector('.user-toggle');
    const dropdown = userMenu.querySelector('.dropdown');

    // Toggle dropdown on click
    toggle.addEventListener('click', function(e) {
        e.stopPropagation(); // prevent closing immediately
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    // Close dropdown when clicking anywhere else
    document.addEventListener('click', function() {
        dropdown.style.display = 'none';
    });
});
</script>
