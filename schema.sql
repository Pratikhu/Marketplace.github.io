CREATE DATABASE IF NOT EXISTS xaviershop;
USE xaviershop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    email VARCHAR(100),
    password VARCHAR(100)
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price INT,
    image VARCHAR(100),
    description TEXT
);

INSERT INTO products (name, price, image, description) VALUES
('Gaming Mouse', 1500, 'mouse.jpg', 'RGB mouse, looks cool'),
('Mechanical Keyboard', 2500, 'keyboard.jpg', 'Loud but satisfying'),
('Headphones', 3000, 'headphones.jpg', 'Nice bass and comfy'),
('USB Drive', 800, 'usb.jpg', '16GB storage, basic'),
('Laptop Stand', 1200, 'stand.jpg', 'Helps posture maybe idk');
