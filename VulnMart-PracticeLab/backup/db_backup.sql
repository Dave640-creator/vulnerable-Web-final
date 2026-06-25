CREATE DATABASE IF NOT EXISTS vulnmart;
USE vulnmart;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(64) NOT NULL,      -- VULNERABLE: unsalted MD5 (crack with John/Hashcat)
  role VARCHAR(20) DEFAULT 'user',    -- VULNERABLE: mass assignment target
  is_admin TINYINT(1) DEFAULT 0,
  bio TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, email, password, role, is_admin, bio) VALUES
('admin',         'admin@vulnmart.test',         MD5('SuperAdmin2024!'), 'admin', 1, 'Site administrator'),
('johndoe',       'john@vulnmart.test',          MD5('password123'),     'user',  0, 'Just a regular shopper'),
('mc_safesearch', 'mc.safesearch@vulnmart.test', MD5('Bobbity'),         'user',  0, 'Rapper. I love safe searching.');

DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  price DECIMAL(10,2),
  description TEXT
);

INSERT INTO products (name, price, description) VALUES
('Apple Juice', 80.00, 'Fresh apple juice'),
('Mango Smoothie', 95.00, 'Creamy mango smoothie'),
('Secret Christmas Juice', 0.00, 'Hidden seasonal item — marked deleted, findable via UNION SELECT');

DROP TABLE IF EXISTS comments;
CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT,
  author VARCHAR(50),
  comment TEXT,            -- VULNERABLE: stored XSS, rendered unescaped
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS feedback;
CREATE TABLE feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  message TEXT,
  captcha_answer VARCHAR(10),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS basket;
CREATE TABLE basket (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  product_id INT,
  quantity INT
);
