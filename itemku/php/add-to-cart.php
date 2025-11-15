<?php
require_once 'config.php';

if (!isLoggedIn()) {
    $_SESSION['error_message'] = "Please login to add items to cart";
    redirect('/itemku/php/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $userId = $_SESSION['user_id'];

    $productQuery = $conn->query("SELECT stock FROM products WHERE id = $productId");

    if ($productQuery->num_rows === 0) {
        $_SESSION['error_message'] = "Product not found";
        redirect('/itemku/php/products.php');
    }

    $product = $productQuery->fetch_assoc();

    if ($quantity > $product['stock']) {
        $_SESSION['error_message'] = "Requested quantity exceeds available stock";
        redirect("/itemku/php/product-detail.php?id=$productId");
    }

    $existingItem = $conn->query("SELECT * FROM cart WHERE user_id = $userId AND product_id = $productId");

    if ($existingItem->num_rows > 0) {
        $item = $existingItem->fetch_assoc();
        $newQuantity = $item['quantity'] + $quantity;

        if ($newQuantity > $product['stock']) {
            $_SESSION['error_message'] = "Cannot add more items. Stock limit reached";
            redirect("/itemku/php/product-detail.php?id=$productId");
        }

        $conn->query("UPDATE cart SET quantity = $newQuantity WHERE id = {$item['id']}");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($userId, $productId, $quantity)");
    }

    $_SESSION['success_message'] = "Product added to cart successfully";
    redirect('/itemku/php/cart.php');
} else {
    redirect('/itemku/php/products.php');
}
?>
