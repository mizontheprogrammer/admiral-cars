-- Admiral Motors database
-- Import this file through phpMyAdmin in XAMPP.

CREATE DATABASE IF NOT EXISTS admiral_motors_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE admiral_motors_db;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    contact_number VARCHAR(40) NOT NULL,
    role ENUM('buyer', 'admin') NOT NULL DEFAULT 'buyer',
    account_status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    email_verified_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(80) NOT NULL UNIQUE,
    description VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE cars (
    car_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    car_name VARCHAR(150) NOT NULL,
    model_year SMALLINT UNSIGNED NOT NULL,
    color VARCHAR(60) NOT NULL,
    transmission VARCHAR(40) NOT NULL,
    fuel_type VARCHAR(40) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    stock_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    description TEXT NULL,
    image_path VARCHAR(255) NULL,
    car_status ENUM('available', 'unavailable', 'archived') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cars_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE carts (
    cart_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_carts_user UNIQUE (user_id),
    CONSTRAINT fk_carts_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cart_items (
    cart_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cart_id INT UNSIGNED NOT NULL,
    car_id INT UNSIGNED NOT NULL,
    quantity TINYINT UNSIGNED NOT NULL DEFAULT 1,
    added_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_cart_car UNIQUE (cart_id, car_id),
    CONSTRAINT fk_cart_items_cart FOREIGN KEY (cart_id)
        REFERENCES carts(cart_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_cart_items_car FOREIGN KEY (car_id)
        REFERENCES cars(car_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    buyer_name VARCHAR(120) NOT NULL,
    buyer_email VARCHAR(150) NOT NULL,
    buyer_contact VARCHAR(40) NOT NULL,
    delivery_address TEXT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    processing_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(12,2) NOT NULL,
    order_status ENUM('pending', 'confirmed', 'cancelled', 'completed') NOT NULL DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    car_id INT UNSIGNED NOT NULL,
    car_name VARCHAR(150) NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    quantity TINYINT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id)
        REFERENCES orders(order_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_order_items_car FOREIGN KEY (car_id)
        REFERENCES cars(car_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE payments (
    payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    payment_method ENUM('bank_transfer', 'dealership_cash', 'financing_inquiry') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    reference_number VARCHAR(100) NULL,
    payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    paid_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id)
        REFERENCES orders(order_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pending_registrations (
    pending_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    contact_number VARCHAR(40) NOT NULL,
    verification_token VARCHAR(128) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE email_verifications (
    verification_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    verification_token VARCHAR(128) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    verified_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_email_verifications_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    audit_log_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    action VARCHAR(150) NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id INT UNSIGNED NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_logs_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_audit_user_date (user_id, created_at)
) ENGINE=InnoDB;

-- Sample accounts. The password for both accounts is: password
-- Replace these with PHP password_hash() values before deploying a real website.
INSERT INTO users (full_name, email, password_hash, address, contact_number, role, email_verified_at) VALUES
('System Admin', 'admin@admiralmotors.test', '$2y$10$U3hl5OqlE67rUWATn4Wm/.gQD17MPT2h7TZ7BcOBwLInBtAN48yTS', 'Admiral Motors Office, Quezon City', '09171234567', 'admin', NOW()),
('Juan Dela Cruz', 'buyer@admiralmotors.test', '$2y$10$U3hl5OqlE67rUWATn4Wm/.gQD17MPT2h7TZ7BcOBwLInBtAN48yTS', '123 Sample Street, Quezon City', '09181234567', 'buyer', NOW());

INSERT INTO categories (category_name, description) VALUES
('Sports Car', 'High-performance two-door sports cars'),
('Grand Tourer', 'Performance cars designed for long-distance driving');

INSERT INTO cars (category_id, car_name, model_year, color, transmission, fuel_type, price, stock_quantity, description, image_path) VALUES
(1, 'Admiral Veloce', 2025, 'Navy Blue', 'Automatic', 'Petrol', 8950000.00, 2, 'Flagship performance coupe with a refined cabin.', 'assets/images/sports-car-hero.png'),
(1, 'Apex GT-R', 2024, 'Silver Blue', 'Automatic', 'Petrol', 7480000.00, 1, 'Track-inspired coupe for everyday driving.', 'assets/images/sports-car-hero.png'),
(1, 'Northline RS', 2023, 'Graphite', 'Automatic', 'Petrol', 6750000.00, 4, 'Balanced sports coupe with responsive handling.', 'assets/images/sports-car-hero.png'),
(2, 'Mirage S', 2025, 'Crimson', 'Automatic', 'Hybrid', 9280000.00, 5, 'Modern grand tourer with hybrid performance.', 'assets/images/sports-car-hero.png');

INSERT INTO carts (user_id) VALUES (2);
INSERT INTO cart_items (cart_id, car_id, quantity) VALUES (1, 1, 1);

INSERT INTO orders (user_id, order_number, buyer_name, buyer_email, buyer_contact, delivery_address, subtotal, processing_fee, total_amount, order_status, payment_status) VALUES
(2, 'AM-2026-0001', 'Juan Dela Cruz', 'buyer@admiralmotors.test', '09181234567', '123 Sample Street, Quezon City', 7480000.00, 0.00, 7480000.00, 'confirmed', 'pending');

INSERT INTO order_items (order_id, car_id, car_name, unit_price, quantity) VALUES
(1, 2, 'Apex GT-R', 7480000.00, 1);

INSERT INTO payments (order_id, payment_method, amount, payment_status) VALUES
(1, 'bank_transfer', 7480000.00, 'pending');

INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address) VALUES
(1, 'Added car to inventory', 'car', 1, 'Created sample inventory record: Admiral Veloce', '127.0.0.1'),
(1, 'Updated car price', 'car', 2, 'Set Apex GT-R price to PHP 7,480,000.00', '127.0.0.1');
