<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

// VULNERABILITY: IDOR (Insecure Direct Object Reference)
// No authentication check
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$query = "SELECT * FROM orders WHERE id = $id";
$res = mysqli_query($conn, $query);

if ($res && mysqli_num_rows($res) > 0) {
    $order = mysqli_fetch_assoc($res);
    $items_res = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $id");
    $items = [];
    while($item = mysqli_fetch_assoc($items_res)) {
        $items[] = $item;
    }
    $order['items'] = $items;
    echo json_encode($order);
} else {
    echo json_encode(["error" => "Order not found"]);
}
?>


