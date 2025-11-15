<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartId = intval($_POST['cart_id']);
    $userId = $_SESSION['user_id'];

    $conn->query("DELETE FROM cart WHERE id = $cartId AND user_id = $userId");

    $_SESSION['success_message'] = "Item removed from cart";
}

redirect('/itemku/php/cart.php');
?>
