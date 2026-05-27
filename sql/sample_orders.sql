-- IDOR Lab 13 + track-order labs — sample orders (idempotent, safe to re-run)
INSERT INTO orders (id, user_id, total, status, address, phone) VALUES
(1, 2, 85000.00, 'delivered', '42 Student Lane, Lab City', '9876543210'),
(2, 1, 125000.00, 'shipped', 'ACEP HQ Admin Block', '9000000001')
ON DUPLICATE KEY UPDATE
  user_id = VALUES(user_id),
  total = VALUES(total),
  status = VALUES(status),
  address = VALUES(address),
  phone = VALUES(phone);

DELETE FROM order_items WHERE order_id IN (1, 2);

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 2, 1, 85000.00),
(2, 1, 1, 125000.00);
