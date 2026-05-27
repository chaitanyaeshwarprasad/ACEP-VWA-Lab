<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

// VULNERABILITY: IDOR (Insecure Direct Object Reference)
// No authentication check, no ownership check
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$query = "SELECT id, username, email, role, bio, created_at FROM users WHERE id = $id";
$res = mysqli_query($conn, $query);

if ($res && mysqli_num_rows($res) > 0) {
    echo json_encode(mysqli_fetch_assoc($res));
} else {
    echo json_encode(["error" => "User not found"]);
}
?>


