-- =========================================================
-- SI KLIPPA — Setup Database
-- Jalankan script ini di phpMyAdmin atau MySQL CLI.
-- =========================================================

CREATE DATABASE IF NOT EXISTS siklippa
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE siklippa;

CREATE TABLE IF NOT EXISTS admin (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- CARA MEMBUAT AKUN ADMIN:
--
-- 1. Buka terminal / CMD, jalankan:
--    php -r "echo password_hash('password_anda', PASSWORD_DEFAULT);"
--
-- 2. Copy hash yang keluar (contoh: $2y$10$xxxxx...),
--    lalu INSERT manual via phpMyAdmin:
--
--    INSERT INTO admin (username, password_hash)
--    VALUES ('admin', '$2y$10$HASH_HASIL_DARI_LANGKAH_1');
--
-- JANGAN hardcode password di source code!
-- =========================================================
