CREATE DATABASE IF NOT EXISTS kim_cafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kim_cafe;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(32) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(60) NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT,
  image_url VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(50),
  payment_method VARCHAR(50) NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  order_items JSON NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin');

INSERT IGNORE INTO products (name, category, price, description, image_url) VALUES
('Spanish Latte', 'Hot Coffee', 145.00, 'Creamy espresso with a smooth caramel finish.', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80'),
('Cappuccino', 'Hot Coffee', 135.00, 'Classic espresso drink topped with velvety foam.', 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=900&q=80'),
('Americano', 'Hot Coffee', 110.00, 'Simple espresso and hot water with bold flavor.', 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=900&q=80'),
('Matcha Latte', 'Matcha', 150.00, 'Warm matcha latte with a gentle sweetness.', 'https://images.unsplash.com/photo-1510626176961-4b57ede17aa5?auto=format&fit=crop&w=900&q=80'),
('Iced Mocha', 'Iced Coffee', 155.00, 'Chilled chocolate espresso drink with rich flavor.', 'https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=900&q=80'),
('Croissant', 'Pastries', 105.00, 'Flaky butter pastry baked fresh every day.', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80'),
('Chocolate Chip Cookie', 'Desserts', 75.00, 'Soft cookie with chocolate chunks in every bite.', 'https://images.unsplash.com/photo-1551022371-7b5e6d0a77c3?auto=format&fit=crop&w=900&q=80'),
('Blueberry Cheesecake', 'Desserts', 145.00, 'Creamy cheesecake topped with a blueberry glaze.', 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=900&q=80'),
('Pasta', 'Meals', 145.00, 'Comforting pasta with rich sauce and fresh herbs.', 'https://images.unsplash.com/photo-1525755694124-17bbd8f3e5d4?auto=format&fit=crop&w=900&q=80'),
('Fries', 'Meals', 95.00, 'Crispy golden fries served warm and crunchy.', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80'),
('Chicken Sandwich', 'Meals', 165.00, 'Toasted sandwich with tender chicken and greens.', 'https://images.unsplash.com/photo-1543332164-4e6ae5a9df9c?auto=format&fit=crop&w=900&q=80');
