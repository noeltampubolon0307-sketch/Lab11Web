-- Instalasi baru (Praktikum 10 + 11). Aman dijalankan berulang.
-- Jika database latihan_oop dari Praktikum 10 SUDAH berisi data, pakai migrasi_praktikum11.sql.
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Akun contoh. password_hash di bawah adalah HASH dari password uji DUMMY "Uji12345"
-- (bukan password asli siapa pun; ganti setelah pengujian). INSERT IGNORE: aman dijalankan berulang.
INSERT IGNORE INTO users (nama, email, password_hash, role) VALUES
('Rina Pratama',  'rina@example.com',  '$2y$10$vjruvDUhtlpIEwDGelpXGeA3eLUdfofk8ld1BK52GRS8om.4YuQ9W', 'user'),
('Budi Santoso',  'budi@example.com',  '$2y$10$vjruvDUhtlpIEwDGelpXGeA3eLUdfofk8ld1BK52GRS8om.4YuQ9W', 'user'),
('Admin Uji',     'admin@example.com', '$2y$10$vjruvDUhtlpIEwDGelpXGeA3eLUdfofk8ld1BK52GRS8om.4YuQ9W', 'admin');
