<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'valid' => false,
        'otp_valid' => false,
        'message' => 'Not logged in',
    ], JSON_PRETTY_PRINT);
    exit;
}

if (!isset($_SESSION['pw_change_otp'])) {
    $_SESSION['pw_change_otp'] = substr((string)time(), -6);
}

$otp = trim($_POST['otp'] ?? $_GET['otp'] ?? '');
$expected = $_SESSION['pw_change_otp'] ?? '';
$ok = ($otp !== '' && $otp === $expected);

// LAB: JSON response — students bypass by editing this in Burp (response intercept).
echo json_encode([
    'success' => $ok,
    'valid' => $ok,
    'otp_valid' => $ok,
    'message' => $ok ? 'OTP verified' : 'Invalid OTP',
], JSON_PRETTY_PRINT);
