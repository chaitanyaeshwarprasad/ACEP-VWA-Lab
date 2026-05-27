<?php
// Optional per-machine overrides (Kali/Linux lab uses config/local.php for DB user).
$local = __DIR__ . '/local.php';
if (is_readable($local)) {
    require $local;
}

// Database configuration (defaults for XAMPP/Windows)
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'acep_shop');

// PHP 8.1+ throws on failed queries by default — turn off so SQLi labs show hints, not fatals.
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();
if ($conn) {
    mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 3);
    @mysqli_real_connect($conn, DB_HOST, DB_USER, DB_PASS, DB_NAME);
}

if (!$conn || mysqli_connect_errno()) {
    die('Connection failed: start MySQL in XAMPP. ' . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

require_once __DIR__ . '/../includes/seed_lab_orders.php';
acep_seed_lab_orders($conn);

// Debug mode - shows errors in development
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Base URL: auto-detect current host/IP unless set in local.php.
if (!defined('BASE_URL')) {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $appName = basename(dirname(__DIR__)); // e.g. "ACEP VWA Lab"
    $appPath = '/' . rawurlencode($appName) . '/';
    define('BASE_URL', $scheme . '://' . $host . $appPath);
}
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('SITE_NAME', 'ACEP Shop');
?>

