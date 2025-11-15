<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartId = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    $userId = $_SESSION['user_id'];

    $cartItem = $conn->query("SELECT c.*, p.stock FROM cart c
        LEFT JOIN products p ON c.product_id = p.id
        WHERE c.id = $cartId AND c.user_id = $userId")->fetch_assoc();

    if ($cartItem) {
        if ($quantity > $cartItem['stock']) {
            $_SESSION['error_message'] = "Requested quantity exceeds available stock";
        } else {
            $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cartId");
            $_SESSION['success_message'] = "Cart updated successfully";
        }
    }
}

redirect('/itemku/php/cart.php');
?>
