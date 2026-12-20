DROP DATABASE IF EXISTS restaurant_db;
CREATE DATABASE restaurant_db;
USE restaurant_db;

-- 1. Users (for Sign Up / Login)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Categories (Starters, Mains, Desserts, Drinks)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- 3. Menu Items
CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- 4. Orders (header info)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Preparing', 'Ready', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Order Items (connects orders <-> menu_items)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- Seed Categories
INSERT INTO categories (name) VALUES ('Starters'), ('Mains'), ('Desserts'), ('Drinks');

-- Seed Menu Items matched to your exact WhatsApp image filenames
INSERT INTO menu_items (category_id, name, description, price, image_url) VALUES
-- Desserts (category_id = 3)
(3, 'Strawberry Cheesecake', 'Creamy cheesecake topped with fresh strawberries and strawberry glaze.', 400.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.08.39.jpeg'),
(3, 'Baklava', 'Assorted traditional pistachio and walnut baklava platter.', 650.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.09.11.jpeg'),
(3, 'Donut (1 pc)', 'Soft glazed donut topped with pink icing and rainbow sprinkles.', 200.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.09.50.jpeg'),

-- Mains (category_id = 2)
(2, 'Cheese Burger', 'Beef patty, melted cheddar, tomato, lettuce, and fresh bun.', 750.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.10.44.jpeg'),
(2, 'Mexican Burger', 'Spicy beef patty with cheddar, jalapeno-style toppings, and crisp lettuce.', 600.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.11.25.jpeg'),
(2, 'Vegetable Pizza', 'Stone-baked pizza loaded with mushrooms, tomatoes, olives, and fresh basil.', 500.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.12.18.jpeg'),
(2, 'Pepperoni Pizza', 'Cheesy classic pizza topped with crispy pepperoni slices.', 700.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.12.52.jpeg'),

-- Drinks (category_id = 4)
(4, 'Pepsi', 'Chilled 330ml can of Pepsi.', 90.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.13.19.jpeg'),
(4, 'Sprite', 'Chilled 330ml can of Sprite.', 90.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.13.44.jpeg'),
(4, 'Mirinda', 'Chilled 330ml can of Mirinda Orange.', 90.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.14.07.jpeg'),
(4, 'Blueberry Mojito', 'Refreshing sparkling blueberry mojito with lime and fresh mint.', 300.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.14.39.jpeg'),
(4, 'Strawberry Mojito', 'Chilled sparkling strawberry mojito with fresh berries and mint leaves.', 400.00, 'assets/images/WhatsApp Image 2026-12-20 at 13.15.28.jpeg');