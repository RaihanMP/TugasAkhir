USE ysr_hijab_look;

-- Jalankan sekali pada database lama yang dibuat sebelum fitur admin.
ALTER TABLE users
    ADD COLUMN role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer';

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
