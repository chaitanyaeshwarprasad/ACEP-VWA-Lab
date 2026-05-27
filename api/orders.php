<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

// Vulnerability: Missing Authentication (No session check)
// Vulnerability: IDOR (Access any order by ID)

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Detail view
    $res = mysqli_query($conn, "SELECT * FROM orders WHERE id = $id");
    if ($order = mysqli_fetch_assoc($res)) {
        $items_res = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $id");
        $items = [];
        while($i = mysqli_fetch_assoc($items_res)) $items[] = $i;
        $order['items'] = $items;
        echo json_encode(['status' => 'success', 'data' => $order]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
    }
} else if (isset($_GET['user_id'])) {
    // List view (Sensitive info disclosure)
    $uid = (int)$_GET['user_id'];
    $res = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $uid");
    $orders = [];
    while($o = mysqli_fetch_assoc($res)) $orders[] = $o;
    echo json_encode(['status' => 'success', 'data' => $orders]);
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Order ID or User ID required']);
}
?>


