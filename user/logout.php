<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$_SESSION = [];
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}
setcookie('user_token', '', time() - 3600, '/');
setcookie('acep_auth', '', time() - 3600, '/');
setcookie('user_prefs', '', time() - 3600, '/');

// Redirect with user-controlled parameter (open redirect)
$next = isset($_GET['next']) ? $_GET['next'] : BASE_URL . 'user/login.php';
redirect($next);
?>


