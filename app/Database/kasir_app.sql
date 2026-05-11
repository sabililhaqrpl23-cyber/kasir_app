-- =====================================================
-- DATABASE APLIKASI KASIR LENGKAP
-- =====================================================

-- Hapus database jika sudah ada (HATI-HATI!)
-- DROP DATABASE IF EXISTS kasir_app;

-- Buat database baru
CREATE DATABASE IF NOT EXISTS kasir_app;
USE kasir_app;

-- =====================================================
-- TABEL ADMIN (Login langsung, tidak perlu register)
-- =====================================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL USER (Harus register terlebih dahulu)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL KATEGORI PRODUK
-- =====================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL SUPPLIER
-- =====================================================
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL PRODUK
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(50) NOT NULL UNIQUE,
    product_name VARCHAR(150) NOT NULL,
    category_id INT NOT NULL,
    supplier_id INT NULL,
    purchase_price DECIMAL(12,2) NOT NULL,
    selling_price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    unit VARCHAR(50) DEFAULT 'pcs',
    image VARCHAR(255) NULL,
    description TEXT,
    status ENUM('available', 'out_of_stock') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- =====================================================
-- TABEL PENJUALAN (SALES)
-- =====================================================
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_number VARCHAR(100) NOT NULL UNIQUE,
    cashier_name VARCHAR(100) NOT NULL,
    customer_name VARCHAR(100) NULL,
    total_price DECIMAL(12,2) NOT NULL,
    paid_amount DECIMAL(12,2) NOT NULL,
    change_amount DECIMAL(12,2) NOT NULL,
    payment_method ENUM('cash', 'transfer', 'qris') DEFAULT 'cash',
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL DETAIL PENJUALAN
-- =====================================================
CREATE TABLE IF NOT EXISTS sale_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- =====================================================
-- TABEL LOG AKTIVITAS
-- =====================================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    activity TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABEL PENGATURAN TOKO
-- =====================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- INSERT DATA ADMIN DEFAULT
-- Password: admin123 (sudah di-hash dengan bcrypt)
-- =====================================================
INSERT INTO admin (username, email, password, status) VALUES
('admin', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

-- =====================================================
-- INSERT DATA PENGATURAN TOKO DEFAULT
-- =====================================================
INSERT INTO settings (setting_key, setting_value) VALUES
('store_name', 'Aplikasi Kasir'),
('store_address', 'Jl. Contoh No. 123, Kota Contoh'),
('store_phone', '(021) 12345678'),
('store_email', 'info@kasir.com');

-- =====================================================
-- INSERT DATA KATEGORI
-- =====================================================
INSERT INTO categories (category_name, description) VALUES
('Makanan', 'Produk makanan ringan dan berat'),
('Minuman', 'Produk minuman dalam kemasan'),
('Elektronik', 'Barang elektronik dan aksesoris'),
('ATK', 'Alat Tulis Kantor'),
('Rumah Tangga', 'Kebutuhan rumah tangga sehari-hari'),
('Rokok', 'Produk tembakau dan rokok'),
('Kesehatan', 'Produk kesehatan dan kebersihan');

-- =====================================================
-- INSERT DATA SUPPLIER
-- =====================================================
INSERT INTO suppliers (supplier_name, phone, email, address) VALUES
('PT Sumber Rezeki', '081234567890', 'sumberrezeki@gmail.com', 'Jl. Medan No. 123, Medan'),
('CV Maju Jaya', '082345678901', 'majujaya@gmail.com', 'Jl. Binjai No. 45, Binjai'),
('UD Berkah', '083456789012', 'berkah@gmail.com', 'Jl. Jakarta No. 67, Jakarta'),
('PT Indo Food', '084567890123', 'indofood@gmail.com', 'Jl. Surabaya No. 89, Surabaya'),
('CV Elektronik Jaya', '085678901234', 'elektronikjaya@gmail.com', 'Jl. Bandung No. 12, Bandung');

-- =====================================================
-- INSERT DATA PRODUK
-- =====================================================
INSERT INTO products (product_code, product_name, category_id, supplier_id, purchase_price, selling_price, stock, unit, description) VALUES
('PRD001', 'Indomie Goreng', 1, 1, 2500, 3500, 200, 'pcs', 'Mie instan rasa goreng'),
('PRD002', 'Indomie Kuah Ayam', 1, 1, 2500, 3500, 180, 'pcs', 'Mie instan kuah rasa ayam'),
('PRD003', 'Mie Sedap Goreng', 1, 1, 2300, 3200, 150, 'pcs', 'Mie sedap rasa goreng'),
('PRD004', 'Aqua 600ml', 2, 1, 2000, 4000, 120, 'botol', 'Air mineral Aqua 600ml'),
('PRD005', 'Teh Pucuk 350ml', 2, 1, 3000, 5000, 100, 'botol', 'Teh pucuk botol 350ml'),
('PRD006', 'Coca Cola 330ml', 2, 4, 4500, 6000, 80, 'kaleng', 'Coca cola kaleng'),
('PRD007', 'Fanta 330ml', 2, 4, 4500, 6000, 75, 'kaleng', 'Fanta rasa jeruk'),
('PRD008', 'Sprite 330ml', 2, 4, 4500, 6000, 70, 'kaleng', 'Sprite kaleng'),
('PRD009', 'Pensil 2B', 4, 2, 1500, 3000, 200, 'pcs', 'Pensil 2B untuk sekolah'),
('PRD010', 'Buku Tulis 38 Lembar', 4, 2, 3000, 6000, 150, 'pcs', 'Buku tulis 38 lembar'),
('PRD011', 'Bolpoin Hitam', 4, 2, 2000, 4000, 180, 'pcs', 'Bolpoin hitam standar'),
('PRD012', 'Lampu LED 5 Watt', 3, 5, 15000, 25000, 50, 'pcs', 'Lampu LED hemat energi'),
('PRD013', 'Baterai AA', 3, 5, 5000, 9000, 100, 'pcs', 'Baterai AA ABC'),
('PRD014', 'Gula Pasir 1kg', 5, 1, 12000, 16000, 60, 'kg', 'Gula pasir putih'),
('PRD015', 'Minyak Goreng 1L', 5, 1, 14000, 19000, 50, 'liter', 'Minyak goreng sawit'),
('PRD016', 'Sabun Cuci Piring', 5, 3, 8000, 12000, 80, 'pcs', 'Sabun cuci piring 400ml'),
('PRD017', 'Sampoerna Mild 12', 6, 3, 20000, 22500, 40, 'batang', 'Rokok Sampoerna Mild 12 batang'),
('PRD018', 'Dji Sam Soe 12', 6, 3, 21000, 23500, 35, 'batang', 'Rokok Dji Sam Soe 12 batang'),
('PRD019', 'Paracetamol 500mg', 7, NULL, 5000, 8000, 100, 'strip', 'Obat sakit kepala'),
('PRD020', 'Masker Medis', 7, NULL, 10000, 15000, 200, 'box', 'Masker medis 50 pcs/box');

-- =====================================================
-- INSERT DATA SAMPLE TRANSAKSI (Untuk testing)
-- =====================================================
INSERT INTO sales (invoice_number, cashier_name, customer_name, total_price, paid_amount, change_amount, payment_method, sale_date) VALUES
('INV-20240401-001', 'admin', 'Budi Santoso', 35000, 50000, 15000, 'cash', '2024-04-01 10:30:00'),
('INV-20240401-002', 'admin', 'Siti Aminah', 52000, 52000, 0, 'qris', '2024-04-01 14:20:00'),
('INV-20240402-001', 'admin', 'Umum', 28500, 30000, 1500, 'cash', '2024-04-02 09:15:00'),
('INV-20240402-002', 'admin', 'Ahmad Rizal', 67000, 70000, 3000, 'transfer', '2024-04-02 16:45:00'),
('INV-20240403-001', 'admin', 'Umum', 44500, 50000, 5500, 'cash', '2024-04-03 11:00:00');

-- =====================================================
-- INSERT DETAIL TRANSAKSI
-- =====================================================
INSERT INTO sale_details (sale_id, product_id, qty, price, subtotal) VALUES
(1, 1, 2, 3500, 7000),
(1, 4, 3, 4000, 12000),
(1, 17, 1, 22500, 22500),
(1, 9, 3, 3000, 9000),
(2, 6, 2, 6000, 12000),
(2, 7, 2, 6000, 12000),
(2, 10, 1, 6000, 6000),
(2, 15, 1, 19000, 19000),
(3, 3, 2, 3200, 6400),
(3, 5, 1, 5000, 5000),
(3, 9, 5, 3000, 15000),
(4, 2, 3, 3500, 10500),
(4, 8, 2, 6000, 12000),
(4, 18, 1, 23500, 23500),
(4, 4, 4, 4000, 16000),
(5, 1, 2, 3500, 7000),
(5, 5, 3, 5000, 15000),
(5, 14, 1, 16000, 16000),
(5, 9, 2, 3000, 6000);

-- =====================================================
-- UPDATE STOK PRODUK SETELAH TRANSAKSI
-- =====================================================
UPDATE products SET stock = stock - 2 WHERE id = 1;
UPDATE products SET stock = stock - 3 WHERE id = 4;
UPDATE products SET stock = stock - 1 WHERE id = 17;
UPDATE products SET stock = stock - 3 WHERE id = 9;
UPDATE products SET stock = stock - 2 WHERE id = 6;
UPDATE products SET stock = stock - 2 WHERE id = 7;
UPDATE products SET stock = stock - 1 WHERE id = 10;
UPDATE products SET stock = stock - 1 WHERE id = 15;
UPDATE products SET stock = stock - 2 WHERE id = 3;
UPDATE products SET stock = stock - 1 WHERE id = 5;
UPDATE products SET stock = stock - 5 WHERE id = 9;
UPDATE products SET stock = stock - 3 WHERE id = 2;
UPDATE products SET stock = stock - 2 WHERE id = 8;
UPDATE products SET stock = stock - 1 WHERE id = 18;
UPDATE products SET stock = stock - 4 WHERE id = 4;
UPDATE products SET stock = stock - 2 WHERE id = 1;
UPDATE products SET stock = stock - 3 WHERE id = 5;
UPDATE products SET stock = stock - 1 WHERE id = 14;
UPDATE products SET stock = stock - 2 WHERE id = 9;

-- =====================================================
-- INSERT LOG AKTIVITAS SAMPLE
-- =====================================================
INSERT INTO activity_logs (username, activity) VALUES
('admin', 'Login ke sistem'),
('admin', 'Menambah produk baru'),
('admin', 'Melakukan transaksi penjualan INV-20240401-001'),
('admin', 'Logout dari sistem');

-- =====================================================
-- VIEW UNTUK LAPORAN
-- =====================================================

-- View laporan penjualan harian
CREATE OR REPLACE VIEW view_daily_sales AS
SELECT 
    DATE(sale_date) as sale_date,
    COUNT(*) as total_transactions,
    SUM(total_price) as total_income,
    AVG(total_price) as average_transaction
FROM sales
GROUP BY DATE(sale_date)
ORDER BY sale_date DESC;

-- View produk terlaris
CREATE OR REPLACE VIEW view_top_products AS
SELECT 
    p.id,
    p.product_code,
    p.product_name,
    COALESCE(SUM(sd.qty), 0) as total_sold,
    COALESCE(SUM(sd.subtotal), 0) as total_revenue
FROM products p
LEFT JOIN sale_details sd ON p.id = sd.product_id
GROUP BY p.id
ORDER BY total_sold DESC
LIMIT 10;

-- =====================================================
-- QUERY UNTUK CEK DATA
-- =====================================================

-- Cek semua admin
SELECT * FROM admin;

-- Cek semua user
SELECT * FROM users;

-- Cek pengaturan toko
SELECT * FROM settings;

-- Cek semua produk
SELECT p.*, c.category_name, s.supplier_name 
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN suppliers s ON p.supplier_id = s.id;

-- Cek semua transaksi
SELECT * FROM sales ORDER BY id DESC;

-- Cek stok produk yang menipis (<= 10)
SELECT * FROM products WHERE stock <= 10;

-- =====================================================
-- SELESAI
-- =====================================================