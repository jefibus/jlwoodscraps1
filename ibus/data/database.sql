-- jiwoods_db.sql
CREATE DATABASE IF NOT EXISTS jiwoods_db;
USE jiwoods_db;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    customer_name VARCHAR(255),
    email VARCHAR(100),
    address TEXT,
    items TEXT,
    total DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Custom Orders table
CREATE TABLE IF NOT EXISTS custom_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    wood_type VARCHAR(100),
    size VARCHAR(100),
    engraving VARCHAR(255),
    instructions TEXT,
    design_file VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert sample data into products
INSERT INTO products (name, description, price, image) VALUES
('Dining Table Set', 'Solid wood dining table with 6 matching chairs.', 12000.00, 'Uploads/0d3e5151-e16e-41f4-8f4f-d7c5c6011db9.jpg'),
('Chair Dining Table Set', 'Handcrafted coaster made from reclaimed wood.', 5000.00, 'img/4-chair-dining-table-set-500x500.jpg'),
('Punel Door', 'Eco-friendly planter box perfect for succulents.', 5000.00, 'img/189a044ec79496c4732acb4580d8aec3.jpg'),
('Wooden Jewelry Box', 'Handmade jewelry storage box from wood scraps.', 8000.00, 'img/door4.jpg'),
('Rustic Serving Tray', 'Serving tray made from reclaimed wood.', 9800.00, 'img/table3.jpeg');

-- Insert sample user (password: test123)
INSERT INTO users (username, email, password) VALUES
('testuser', 'test@jiwoods.com', '$2y$10$Xl6J3y4y6Qz4z3z5x6y7z.3z5x6y7z8A9B0C1D2E3F4G5H6I7J8K9');

-- Insert sample order
INSERT INTO orders (user_id, customer_name, email, address, items, total, status) VALUES
(1, 'Test User', 'test@jiwoods.com', '123 Test St, City', '[{"name":"Dining Table Set","quantity":1,"price":12000}]', 12000.00, 'Pending');

-- Insert sample custom order
INSERT INTO custom_orders (user_id, customer_name, email, address, wood_type, size, engraving, instructions, design_file, status) VALUES
(1, 'Test User', 'test@jiwoods.com', '123 Test St, City', 'Mahogany', '30x20x5', 'Happy Anniversary', 'Please ensure smooth finish', 'Uploads/sample_design.jpg', 'Pending');

ALTER TABLE orders ADD region VARCHAR(100);
ALTER TABLE orders ADD province VARCHAR(100);
ALTER TABLE orders ADD city VARCHAR(100);
ALTER TABLE orders ADD barangay VARCHAR(100);
ALTER TABLE orders ADD postal_code VARCHAR(10);
ALTER TABLE orders ADD tracking_number VARCHAR(50);

ALTER TABLE custom_orders ADD region VARCHAR(100);
ALTER TABLE custom_orders ADD province VARCHAR(100);
ALTER TABLE custom_orders ADD city VARCHAR(100);
ALTER TABLE custom_orders ADD barangay VARCHAR(100);
ALTER TABLE custom_orders ADD postal_code VARCHAR(10);
ALTER TABLE custom_orders ADD tracking_number VARCHAR(50);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    region VARCHAR(100) NOT NULL DEFAULT '',
    province VARCHAR(100) NOT NULL DEFAULT '',
    city VARCHAR(100) NOT NULL DEFAULT '',
    barangay VARCHAR(100) NOT NULL DEFAULT '',
    postal_code VARCHAR(100) NOT NULL DEFAULT '',
    items JSON NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE custom_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    region VARCHAR(100) NOT NULL DEFAULT '',
    province VARCHAR(100) NOT NULL DEFAULT '',
    city VARCHAR(100) NOT NULL DEFAULT '',
    barangay VARCHAR(100) NOT NULL DEFAULT '',
    postal_code VARCHAR(100) NOT NULL DEFAULT '',
    wood_type VARCHAR(50) NOT NULL,
    size VARCHAR(50),
    engraving VARCHAR(100),
    instructions TEXT,
    design_file VARCHAR(255),
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE orders ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Pending';
ALTER TABLE custom_orders ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Pending';
ALTER TABLE custom_orders ADD COLUMN wood_type VARCHAR(50) NOT NULL;

ALTER TABLE users
ADD COLUMN role ENUM('user', 'admin') NOT NULL DEFAULT 'user';