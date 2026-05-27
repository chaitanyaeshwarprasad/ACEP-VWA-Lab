<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/assets.php';

// Session started without secure flags
session_start();

// LAB VULNERABILITY: Cookie-based "remember me" auth can be tampered.
// If the victim's cookie is stolen (XSS/MITM) it can be replayed (hijacking).
// It is also forgeable (no signature) to become admin (bypass).
// Students: logout first (or use a fresh private window) — an existing session blocks the cookie.
if (!isset($_SESSION['user_id']) && isset($_COOKIE['acep_auth'])) {
    $raw = base64_decode($_COOKIE['acep_auth'], true);
    if ($raw !== false) {
        $parts = explode('|', $raw);
        // Expected: user_id|username|role
        if (count($parts) >= 3) {
            $_SESSION['user_id'] = (int)$parts[0];         // IDOR-like trust
            $_SESSION['username'] = $parts[1];
            $_SESSION['role'] = $parts[2];                 // privilege escalation
        }
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function getCurrentUser() {
    global $conn;
    if (!isLoggedIn()) return null;
    $id = $_SESSION['user_id'];
    // Direct query without prepared statements
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    return mysqli_fetch_assoc($result);
}

function redirect($url) {
    // Open redirect - no validation on URL
    // If URL is not absolute, prepend BASE_URL to ensure it works across deep folders
    if (!preg_match('~^(https?:)?//~', $url)) {
        // If it starts with a slash, it's relative to root, else relative to BASE_URL
        if (substr($url, 0, 1) === '/') {
            $url = 'http://' . $_SERVER['HTTP_HOST'] . $url;
        } else {
            // If we are in a subdirectory like /user/, redirecting to 'index.php' 
            // should probably go to root index.php in most cases for our app structure
            $url = BASE_URL . $url;
        }
    }
    header("Location: " . $url);
    exit();
}

function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

function getCartCount() {
    global $conn;
    if (!isLoggedIn()) return 0;
    $uid = $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $row = mysqli_fetch_assoc($res);
    return $row['total'] ?? 0;
}
function getProductImage($image) {
    if (empty($image)) {
        return BASE_URL . 'assets/img/laptop.svg';
    }
    if (strpos($image, 'http') === 0 || strpos($image, '//') === 0) {
        return $image;
    }
    return BASE_URL . ltrim($image, '/');
}
?>


