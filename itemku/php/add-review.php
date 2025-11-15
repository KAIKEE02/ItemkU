<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $comment = sanitize($_POST['comment']);
    $userId = $_SESSION['user_id'];

    if ($rating < 1 || $rating > 5) {
        $_SESSION['error_message'] = "Invalid rating value";
        redirect("/itemku/php/product-detail.php?id=$productId");
    }

    $existingReview = $conn->query("SELECT id FROM reviews WHERE product_id = $productId AND user_id = $userId");

    if ($existingReview->num_rows > 0) {
        $_SESSION['error_message'] = "You have already reviewed this product";
    } else {
        $query = "INSERT INTO reviews (product_id, user_id, rating, comment)
                 VALUES ($productId, $userId, $rating, '$comment')";

        if ($conn->query($query)) {
            $_SESSION['success_message'] = "Review submitted successfully";
        } else {
            $_SESSION['error_message'] = "Failed to submit review";
        }
    }

    redirect("/itemku/php/product-detail.php?id=$productId");
} else {
    redirect('/itemku/php/products.php');
}
?>
