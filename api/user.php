<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

// Vulnerability: Missing Authentication check (anyone can access if they know the ID)
// Vulnerability: IDOR (can access any user profile by changing ID)

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $result = mysqli_query($conn, "SELECT id, username, email, role FROM users WHERE id = $id");
    if ($user = mysqli_fetch_assoc($result)) {
        echo json_encode(['status' => 'success', 'data' => $user]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Valid user ID required']);
}
?>


