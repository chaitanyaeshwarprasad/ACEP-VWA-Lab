-- Database: acep_shop
CREATE DATABASE IF NOT EXISTS acep_shop;
USE acep_shop;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    image TEXT,
    stock INT DEFAULT 10,
    rating DECIMAL(2,1) DEFAULT 4.0
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    address TEXT,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_name VARCHAR(100),
    review TEXT,
    rating INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Data with GENERIC images (no brands)
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@acep.shop', MD5('admin123'), 'admin'),
('user', 'user@example.com', MD5('user123'), 'user')
ON DUPLICATE KEY UPDATE username = VALUES(username);

INSERT INTO products (name, description, price, category, image, stock, rating) VALUES 
('Pro Laptop Z1', 'High-performance laptop for professional work and creative tasks. Built for speed.', 125000.00, 'Laptops', 'assets/img/laptop.svg', 5, 4.9),
('X-Phone 15', 'Elegant design with advanced camera features and ultra-long battery life.', 85000.00, 'Smartphones', 'assets/img/phone.svg', 12, 4.7),
('Studio Headphones V2', 'Experience crystal clear sound with active noise cancellation and ergonomic fit.', 15000.00, 'Accessories', 'assets/img/headphones.svg', 25, 4.5),
('Ultra Gaming Mouse', 'Precision sensor and customisable RGB lights. Designed for competitive gameplay.', 4500.00, 'Accessories', 'assets/img/mouse.svg', 50, 4.8),
('Smart Watch Series X', 'Track your health and stay connected with this premium wearable device.', 12000.00, 'Accessories', 'assets/img/watch.svg', 30, 4.3),
('Wireless Keyboard K9', 'Silent keys and long-lasting battery. Perfect for home and office use.', 3500.00, 'Accessories', 'assets/img/keyboard.svg', 45, 4.4),
('Pro Tablet T7', 'Versatile tablet with stunning display. Ideal for drawing and streaming.', 45000.00, 'Tablets', 'assets/img/tablet.svg', 10, 4.6),
('4K Action Camera', 'Capture your adventures in high definition. Waterproof and durable design.', 22000.00, 'Cameras', 'assets/img/camera.svg', 15, 4.2);

-- Sample orders for IDOR / track-order labs (user id 1=admin, 2=user)
INSERT INTO orders (id, user_id, total, status, address, phone) VALUES
(1, 2, 85000.00, 'delivered', '42 Student Lane, Lab City', '9876543210'),
(2, 1, 125000.00, 'shipped', 'ACEP HQ Admin Block', '9000000001')
ON DUPLICATE KEY UPDATE user_id = VALUES(user_id);

DELETE FROM order_items WHERE order_id IN (1, 2);

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 2, 1, 85000.00),
(2, 1, 1, 125000.00);
