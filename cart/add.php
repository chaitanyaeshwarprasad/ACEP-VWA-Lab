<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect(BASE_URL . 'user/login.php?redirect=' . urlencode(BASE_URL . 'cart/cart.php'));
}

// Business logic flaw: accepts price from POST (price tampering)
$product_id = (int)$_POST['product_id'];
$quantity   = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
// Uses POST price without server-side verification - price manipulation
$price      = isset($_POST['price']) ? $_POST['price'] : null;

$uid = $_SESSION['user_id'];

// Check if product exists
$prod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id"));
if (!$prod) {
    redirect(BASE_URL . 'products/shop.php');
}

// If no price sent, get from DB - but overridden by POST
if ($price === null) $price = $prod['price'];

// Check existing cart item
$existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$uid AND product_id=$product_id"));
if ($existing) {
    // No minimum/maximum quantity check - business logic flaw
    $newQty = $existing['quantity'] + $quantity;
    mysqli_query($conn, "UPDATE cart SET quantity=$newQty WHERE id=" . $existing['id']);
} else {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, price) VALUES ($uid, $product_id, $quantity, $price)");
}

// Return to referrer or cart
$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . 'cart/cart.php';
redirect($ref . (strpos($ref,'?')!==false ? '&' : '?') . 'added=1');
?>


