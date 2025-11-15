<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'itemku_db');

// Site Configuration
define('SITE_NAME', 'ItemKu');
define('SITE_URL', 'http://localhost/itemku');
define('CURRENCY', '$');

// Session Configuration
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function formatPrice($price) {
    return CURRENCY . ' ' . number_format($price, 0, ',', '.');
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

function getCurrentUser() {
    global $conn;
    if (!isLoggedIn()) {
        return null;
    }

    $userId = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = $userId";
    $result = $conn->query($query);
    return $result->fetch_assoc();
}

function getCartCount() {
    global $conn;
    if (!isLoggedIn()) {
        return 0;
    }

    $userId = $_SESSION['user_id'];
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $userId";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}
?>
