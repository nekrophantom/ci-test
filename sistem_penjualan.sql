-- ============================================================
-- SISTEM PENJUALAN TOKO - TECHNICAL TEST PHP / MySQL / CI3
-- File : sistem_penjualan.sql
-- DB   : sistem_penjualan
-- ============================================================

CREATE DATABASE IF NOT EXISTS sistem_penjualan
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sistem_penjualan;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS stock_histories;
DROP TABLE IF EXISTS transaction_details;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Tabel : users (User - Test 1.E / Login)
-- ------------------------------------------------------------
CREATE TABLE users (
  id         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  username   VARCHAR(50)      NOT NULL,
  password   VARCHAR(255)     NOT NULL,            -- disimpan sebagai bcrypt (password_hash)
  full_name  VARCHAR(100)     NOT NULL,
  role       ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
  is_active  TINYINT(1)       NOT NULL DEFAULT 1,
  created_at DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel : categories (Master kategori barang - bonus)
-- ------------------------------------------------------------
CREATE TABLE categories (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel : products (Master Barang - Test 1.A)
-- ------------------------------------------------------------
CREATE TABLE products (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  code        VARCHAR(20)   NOT NULL,              -- Kode Barang
  name        VARCHAR(150)  NOT NULL,              -- Nama Barang
  category_id INT UNSIGNED  DEFAULT NULL,          -- Kategori
  price       DECIMAL(12,2) NOT NULL DEFAULT 0,    -- Harga
  stock       INT UNSIGNED  NOT NULL DEFAULT 0,    -- Stok
  unit        VARCHAR(20)   NOT NULL DEFAULT 'pcs',-- Satuan
  status      ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                             ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_code (code),
  KEY idx_products_name (name),
  KEY idx_products_category (category_id),
  KEY idx_products_status (status),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel : transactions (Transaksi Penjualan - Test 1.B)
-- ------------------------------------------------------------
CREATE TABLE transactions (
  id               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  invoice_no       VARCHAR(20)   NOT NULL,          -- No. Transaksi (TRX-xxxxx)
  transaction_date DATETIME      NOT NULL,          -- Tanggal Transaksi
  total            DECIMAL(14,2) NOT NULL DEFAULT 0,-- Total = SUM(subtotal)
  user_id          INT UNSIGNED  NOT NULL,          -- Kasir / user pembuat
  created_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_transactions_invoice (invoice_no),
  KEY idx_transactions_date (transaction_date),
  KEY idx_transactions_user (user_id),
  CONSTRAINT fk_transactions_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel : transaction_details (Detail Transaksi - Test 1.C)
-- Satu transaksi (header) memiliki banyak detail barang.
-- ------------------------------------------------------------
CREATE TABLE transaction_details (
  id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  transaction_id INT UNSIGNED  NOT NULL,
  product_id     INT UNSIGNED  NOT NULL,
  price          DECIMAL(12,2) NOT NULL,            -- harga saat transaksi (snapshot)
  qty            INT UNSIGNED  NOT NULL,            -- Qty
  subtotal       DECIMAL(14,2) NOT NULL,            -- Subtotal = price * qty
  PRIMARY KEY (id),
  KEY idx_detail_transaction (transaction_id),
  KEY idx_detail_product (product_id),
  CONSTRAINT fk_detail_transaction FOREIGN KEY (transaction_id)
    REFERENCES transactions(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_product FOREIGN KEY (product_id)
    REFERENCES products(id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel : stock_histories (Riwayat perubahan stok - bonus)
-- ------------------------------------------------------------
CREATE TABLE stock_histories (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id   INT UNSIGNED NOT NULL,
  type         ENUM('in','out','adjust') NOT NULL DEFAULT 'in',
  qty_change   INT          NOT NULL,               -- +/- perubahan stok
  stock_before INT          NOT NULL,
  stock_after  INT          NOT NULL,
  note         VARCHAR(255) DEFAULT NULL,           -- contoh: TRX-00001
  user_id      INT UNSIGNED DEFAULT NULL,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_stockhist_product (product_id),
  KEY idx_stockhist_date (created_at),
  CONSTRAINT fk_stockhist_product FOREIGN KEY (product_id)
    REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================

-- User login (password: admin123 / kasir123)
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$12$T2aFbohWeY.sAAxsL8IrdufaMpLJvt8gojsqeebEv6fq7gWM8lwLu', 'Administrator', 'admin'),
('kasir', '$2y$12$hyZ3ACdmCHhR61ZwoK4ZJ.7oIGELh3NXLOBgoOPW4dPcsEETBrGUC', 'Kasir Utama',    'kasir');

-- Kategori
INSERT INTO categories (name) VALUES
('Elektronik'),
('Komputer & Aksesoris'),
('Kebersihan'),
('Alat Tulis');

-- Barang
INSERT INTO products (code, name, category_id, price, stock, unit, status) VALUES
('BRG001', 'Keyboard Mechanical', 2, 150000, 50, 'pcs', 'aktif'),
('BRG002', 'Mouse Wireless',      2,  75000, 30, 'pcs', 'aktif'),
('BRG003', 'Monitor 24 inch',     1, 1500000, 10, 'pcs', 'aktif'),
('BRG004', 'Sapu Lantai',         3,  25000,  40, 'pcs', 'aktif'),
('BRG005', 'Pulpen Gel 0.5mm',    4,   5000, 100, 'box', 'aktif'),
('BRG006', 'USB Flashdisk 32GB',  1,  90000,  25, 'pcs', 'aktif'),
('BRG007', 'Kabel HDMI 1.5m',     2,  30000,  60, 'pcs', 'aktif'),
('BRG008', 'Webcam HD 1080p',     2, 250000,  15, 'pcs', 'aktif');

-- Transaksi contoh (untuk laporan / detail)
INSERT INTO transactions (invoice_no, transaction_date, total, user_id) VALUES
('TRX-00001', '2026-08-18 09:15:00', 375000, 2),
('TRX-00002', '2026-08-18 10:30:00', 90000,  2),
('TRX-00003', '2026-08-18 14:05:00', 50000,  2);

INSERT INTO transaction_details (transaction_id, product_id, price, qty, subtotal) VALUES
(1, 1, 150000, 2, 300000),
(1, 2,  75000, 1,  75000),
(2, 6,  90000, 1,  90000),
(3, 5,   5000, 10, 50000);

-- Sesuaikan stok awal dengan transaksi contoh (stok = stok awal - qty terjual)
UPDATE products SET stock = 48 WHERE id = 1;
UPDATE products SET stock = 29 WHERE id = 2;
UPDATE products SET stock = 24 WHERE id = 6;
UPDATE products SET stock = 90 WHERE id = 5;

-- Riwayat stok dari transaksi contoh
INSERT INTO stock_histories (product_id, type, qty_change, stock_before, stock_after, note, user_id) VALUES
(1, 'out', -2, 50, 48, 'TRX-00001', 2),
(2, 'out', -1, 30, 29, 'TRX-00001', 2),
(6, 'out', -1, 25, 24, 'TRX-00002', 2),
(5, 'out', -10, 100, 90, 'TRX-00003', 2);
