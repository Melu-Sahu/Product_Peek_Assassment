CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  description TEXT,
  category_id INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  discount_percent INT NOT NULL DEFAULT 0,
  image_url VARCHAR(255),
  stock_qty INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES
 ('Books'), ('Electronics'), ('Home'), ('Clothing');

INSERT INTO products (name, description, category_id, price, discount_percent, image_url, stock_qty, created_at) VALUES
 ('“Clean PHP” Handbook', 'Practical patterns for maintainable PHP.', 1, 29.99, 0, 'https://via.placeholder.com/400x300', 42, NOW() - INTERVAL 30 DAY),
 ('Noise-Canceling Headphones', 'Over-ear, USB-C, 30h battery.', 2, 199.00, 15, 'https://via.placeholder.com/400x300', 8, NOW() - INTERVAL 10 DAY),
 ('Stainless Steel Kettle', '1.7L, auto shut-off.', 3, 39.95, 0, 'https://via.placeholder.com/400x300', 0, NOW() - INTERVAL 5 DAY),
 ('Unisex Hoodie', 'Fleece-lined, sizes S-XL.', 4, 49.00, 20, 'https://via.placeholder.com/400x300', 25, NOW() - INTERVAL 1 DAY),
 ('USB-C Charger 65W', 'GaN fast charger.', 2, 34.50, 10, 'https://via.placeholder.com/400x300', 100, NOW() - INTERVAL 2 DAY),
 ('Cotton Pillow (2-pack)', 'Hypoallergenic.', 3, 24.00, 0, 'https://via.placeholder.com/400x300', 12, NOW() - INTERVAL 20 DAY),
 ('LED Desk Lamp', 'Dimmable with timer.', 3, 27.99, 5, 'https://via.placeholder.com/400x300', 4, NOW() - INTERVAL 12 DAY),
 ('Graphic Tee', '100% cotton.', 4, 19.99, 0, 'https://via.placeholder.com/400x300', 0, NOW() - INTERVAL 6 DAY),
 ('Bluetooth Speaker', 'IPX7 waterproof.', 2, 59.00, 25, 'https://via.placeholder.com/400x300', 9, NOW() - INTERVAL 4 DAY);
