<?php
/**
 * Ensures sample orders 1 & 2 exist for IDOR / track-order labs.
 * Called from config/db.php — no manual SQL needed.
 */
function acep_seed_lab_orders($conn): void
{
    if (!$conn) {
        return;
    }

    $check = @mysqli_query($conn, 'SELECT id FROM orders WHERE id = 1 LIMIT 1');
    if ($check && mysqli_num_rows($check) > 0) {
        return;
    }

    @mysqli_query($conn, "INSERT INTO orders (id, user_id, total, status, address, phone) VALUES
        (1, 2, 85000.00, 'delivered', '42 Student Lane, Lab City', '9876543210'),
        (2, 1, 125000.00, 'shipped', 'ACEP HQ Admin Block', '9000000001')
        ON DUPLICATE KEY UPDATE user_id = VALUES(user_id)");

    @mysqli_query($conn, 'DELETE FROM order_items WHERE order_id IN (1, 2)');

    @mysqli_query($conn, 'INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
        (1, 2, 1, 85000.00),
        (2, 1, 1, 125000.00)');
}
