DROP DATABASE IF EXISTS product_app_db;
CREATE DATABASE product_app_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app_db;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Seed 4 Categories
INSERT INTO categories (name, description) VALUES
('Electronics', 'Laptops, smartphones, and computer accessories'),
('Books', 'Programming textbooks, technical guides, and novels'),
('Home & Office', 'Ergonomic chairs, desks, and lighting'),
('Sports & Outdoors', 'Fitness equipment and outdoor gear');

-- Seed 14 Sample Products (to test 10-per-page pagination immediately)
INSERT INTO products (name, description, price, category_id) VALUES
('MacBook Air M3', '13-inch laptop with 16GB RAM and 512GB SSD', 1299.00, 1),
('Dell UltraSharp 27 Monitor', '4K USB-C Hub IPS Display', 499.50, 1),
('Logitech MX Master 3S', 'Wireless ergonomic performance mouse', 99.00, 1),
('Keychron K2 Mechanical Keyboard', 'Wireless Bluetooth RGB tactile switches', 89.00, 1),
('Clean Code (Robert C. Martin)', 'A Handbook of Agile Software Craftsmanship', 42.00, 2),
('Designing Data-Intensive Applications', 'Distributed systems and database internals', 54.50, 2),
('Learning PHP, MySQL & JavaScript', 'Full-stack web development guide', 45.99, 2),
('Introduction to Algorithms (CLRS)', 'Comprehensive algorithms textbook', 89.00, 2),
('Ergonomic Mesh Office Chair', 'Adjustable lumbar support and headrest', 245.00, 3),
('Electric Standing Desk', 'Dual-motor height adjustable workstation', 380.00, 3),
('LED Desk Lamp with USB Port', 'Eye-care dimmable study lamp', 32.50, 3),
('Adjustable Dumbbell Set (20kg)', 'Compact home gym weight set', 75.00, 4),
('Yoga Mat Non-Slip 6mm', 'Eco-friendly TPE exercise mat', 28.00, 4),
('Stainless Steel Insulated Bottle', '1L vacuum insulated sports flask', 22.00, 4);

-- ============================================================================
-- Users Table for Authentication (Homework 13)
-- ============================================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Demo account (Username: demo | Password: password)
INSERT IGNORE INTO users (username, email, password) VALUES
('demo', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');