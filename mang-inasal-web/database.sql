CREATE DATABASE IF NOT EXISTS mang_inasal_db;
USE mang_inasal_db;

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100),
    price DECIMAL(10,2),
    description TEXT
);

INSERT INTO menu (item_name, price, description) VALUES 
('PM1 - Chicken Pecho', 189.00, 'Original Inasal Chicken Pecho with Unli-Rice'),
('PM2 - Chicken Bagoong', 195.00, 'Grilled Chicken served with Bagoong rice'),
('Halo-Halo', 85.00, 'Creamy Filipino iced dessert');