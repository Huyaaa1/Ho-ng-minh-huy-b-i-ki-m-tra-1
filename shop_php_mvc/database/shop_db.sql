CREATE DATABASE IF NOT EXISTS shop_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

INSERT INTO categories (name) VALUES
('Điện thoại'), ('Laptop')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Dữ liệu mẫu: chạy một lần để tránh thêm trùng khi chạy lại file.
INSERT INTO products (name, price, quantity, category_id)
SELECT 'iPhone 15', 18000000, 10, c.id FROM categories c
WHERE c.name = 'Điện thoại'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'iPhone 15');

INSERT INTO products (name, price, quantity, category_id)
SELECT 'Samsung Galaxy A55', 9000000, 15, c.id FROM categories c
WHERE c.name = 'Điện thoại'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Samsung Galaxy A55');

INSERT INTO products (name, price, quantity, category_id)
SELECT 'Acer Nitro V15', 25500000, 5, c.id FROM categories c
WHERE c.name = 'Laptop'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Acer Nitro V15');

INSERT INTO products (name, price, quantity, category_id)
SELECT 'Lenovo LOQ', 22000000, 7, c.id FROM categories c
WHERE c.name = 'Laptop'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = 'Lenovo LOQ');
