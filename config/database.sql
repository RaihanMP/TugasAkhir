CREATE DATABASE IF NOT EXISTS ysr_hijab_look
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ysr_hijab_look;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE COMMENT 'Email atau nomor HP yang dipakai untuk login',
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id VARCHAR(80) PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    category VARCHAR(80) NOT NULL,
    tone VARCHAR(80) NOT NULL,
    price INT UNSIGNED NOT NULL,
    material VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    color VARCHAR(24) NOT NULL DEFAULT 'sand',
    badge VARCHAR(60) NOT NULL DEFAULT 'Koleksi YSR',
    image_path VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO products (id, name, category, tone, price, material, description, color, badge, image_path) VALUES
('pashmina-ceruty', 'Pashmina Ceruty', 'Pashmina', 'Mocca', 85000, 'Ceruty premium', 'Pashmina dengan tekstur ringan dan jatuh yang anggun. Mudah dibentuk untuk menemani aktivitas harian maupun acara spesial.', 'sand', 'Best seller', NULL),
('segi-empat-motif', 'Segi Empat Motif', 'Segi Empat', 'Dusty Pink', 75000, 'Voal lembut', 'Hijab segi empat dengan motif lembut dan warna dusty pink yang mudah dipadukan. Bahannya ringan, nyaman, dan mudah dibentuk.', 'rose', 'Favorit', NULL),
('pashmina-premium', 'Pashmina Premium', 'Pashmina', 'Olive', 95000, 'Premium fine voal', 'Pilihan pashmina premium dengan sentuhan warna olive yang tenang. Kainnya lembut dengan tampilan rapi untuk berbagai kesempatan.', 'olive', 'New arrival', NULL),
('hijab-instan', 'Hijab Instan', 'Instan', 'Coffee', 110000, 'Jersey premium', 'Hijab instan praktis dengan bahan lentur dan lembut. Tinggal pakai untuk tampilan rapi dan nyaman sepanjang hari.', 'plum', 'Nyaman dipakai', NULL);

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(32) NOT NULL UNIQUE,
    user_id BIGINT UNSIGNED NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    notes VARCHAR(500) NULL,
    payment_method ENUM('transfer', 'cod') NOT NULL,
    subtotal INT UNSIGNED NOT NULL,
    shipping_cost INT UNSIGNED NOT NULL,
    total INT UNSIGNED NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Menunggu konfirmasi',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id VARCHAR(80) NOT NULL,
    product_name VARCHAR(160) NOT NULL,
    unit_price INT UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL,
    subtotal INT UNSIGNED NOT NULL,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;
