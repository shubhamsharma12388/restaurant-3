-- ============================================
-- Restaurant Ordering System - Database Setup
-- Student: Shubham Sharma | P2837596
-- Run this in phpMyAdmin or MySQL terminal
-- ============================================

CREATE DATABASE IF NOT EXISTS restaurant_orders;
USE restaurant_orders;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number INT NOT NULL,
    waiter_name VARCHAR(100) NOT NULL,
    status ENUM('pending', 'preparing', 'ready', 'served') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    special_request VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Menu items table (sample menu)
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    price DECIMAL(6,2) NOT NULL,
    available TINYINT(1) DEFAULT 1
);

-- Insert sample menu
INSERT INTO menu_items (category, item_name, price) VALUES
('Starters', 'Garlic Bread', 4.50),
('Starters', 'Soup of the Day', 5.00),
('Starters', 'Caesar Salad', 7.50),
('Starters', 'Prawn Cocktail', 8.00),
('Mains', 'Grilled Chicken', 14.00),
('Mains', 'Beef Burger', 13.50),
('Mains', 'Margherita Pizza', 12.00),
('Mains', 'Pasta Carbonara', 11.50),
('Mains', 'Fish and Chips', 13.00),
('Mains', 'Veggie Curry', 10.50),
('Desserts', 'Chocolate Lava Cake', 6.00),
('Desserts', 'Ice Cream Scoop', 4.00),
('Desserts', 'Cheesecake', 5.50),
('Drinks', 'Still Water', 2.00),
('Drinks', 'Sparkling Water', 2.50),
('Drinks', 'Orange Juice', 3.00),
('Drinks', 'Coca-Cola', 2.50),
('Drinks', 'House Wine (Glass)', 5.00),
('Drinks', 'Beer (Pint)', 5.50),
('Drinks', 'Tea / Coffee', 2.50);
("Drinks","Mango Smoothie",4.00)
