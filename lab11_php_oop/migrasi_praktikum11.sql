-- Migrasi bertahap untuk database latihan_oop dari Praktikum 10 yang SUDAH berisi data (modul bagian 4).
-- Jalankan di phpMyAdmin, tab SQL, pada database latihan_oop. Jalankan sekali saja.
USE latihan_oop;

-- 1) Tambah kolom; password_hash dulu boleh NULL agar baris lama tidak error
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2) Isi hash untuk akun lama (hash dari password uji dummy "Uji12345", BUKAN teks biasa)
UPDATE users SET password_hash = '$2y$10$vjruvDUhtlpIEwDGelpXGeA3eLUdfofk8ld1BK52GRS8om.4YuQ9W' WHERE password_hash IS NULL;

-- 3) Setelah semua baris terisi, jadikan wajib (NOT NULL)
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4) Email sudah UNIQUE dari Praktikum 10 (hasil pemeriksaan: SHOW INDEX FROM users;)

-- 5) (Opsional, pengayaan role) jadikan satu akun sebagai admin
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
