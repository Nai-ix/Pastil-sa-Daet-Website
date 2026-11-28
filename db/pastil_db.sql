CREATE DATABASE IF NOT EXISTS pastil_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pastil_db;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL,
    full_name     VARCHAR(100) NOT NULL DEFAULT '',
    email         VARCHAR(255) NOT NULL UNIQUE,
    phone_number  VARCHAR(20)  NOT NULL DEFAULT '',
    password      VARCHAR(255) NOT NULL,
    role          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(50)  NOT NULL,
    slug          VARCHAR(50)  NOT NULL UNIQUE,
    display_order INT NOT NULL DEFAULT 0,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 3. Products Table
CREATE TABLE IF NOT EXISTS products (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    category_id    INT NOT NULL,
    name           VARCHAR(100) NOT NULL,
    description    TEXT NULL,
    price          DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    image          VARCHAR(255) NOT NULL DEFAULT '',
    is_best_seller TINYINT(1) NOT NULL DEFAULT 0,
    is_daily_promo TINYINT(1) NOT NULL DEFAULT 0,
    is_available   TINYINT(1) NOT NULL DEFAULT 1,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- 4. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    order_number   VARCHAR(20)  NOT NULL UNIQUE,
    user_id        INT NULL,
    customer_name  VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20)  NOT NULL,
    service_type   ENUM('take-out', 'dine-in') NOT NULL DEFAULT 'take-out',
    pickup_time    VARCHAR(50)  NOT NULL DEFAULT 'As soon as possible',
    total_amount   DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status         ENUM('new', 'preparing', 'ready', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NULL,
    item_name  VARCHAR(100) NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    subtotal   DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- 6. Messages Table (customer inquiries / contact form)
CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NOT NULL,
    email       VARCHAR(255) NOT NULL,
    subject     VARCHAR(150) NOT NULL DEFAULT 'Inquiry',
    message     TEXT NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO categories (id, name, slug, display_order) VALUES
(1, 'Pastil',  'pastil',  1),
(2, 'Bundles', 'bundles', 2),
(3, 'Drinks',  'drinks',  3),
(4, 'Add-ons', 'add-ons', 4);

INSERT IGNORE INTO users (id, username, full_name, email, phone_number, password, role) VALUES
(1, 'admin', 'Store Admin', 'admin@pastilsadaet.com', '', '$2y$10$tCB6n5m9qG.HTu8xn.jj6Op/OgrlJIqRJu9fUbY8ko6/Q3ATHl6zO', 'admin');
