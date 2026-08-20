<?php
/**
 * SI KLIPPA — Koneksi Database (PDO)
 * Pastikan XAMPP (Apache + MySQL) sudah berjalan.
 */

define('DB_HOST', getenv('DB_HOST') ?: (getenv('MYSQL_ADDON_HOST') ?: 'localhost'));
define('DB_NAME', getenv('DB_NAME') ?: (getenv('MYSQL_ADDON_DB') ?: 'siklippa'));
define('DB_USER', getenv('DB_USER') ?: (getenv('MYSQL_ADDON_USER') ?: 'root'));
define('DB_PASS', getenv('DB_PASS') ?: (getenv('MYSQL_ADDON_PASSWORD') ?: ''));
define('DB_PORT', getenv('DB_PORT') ?: (getenv('MYSQL_ADDON_PORT') ?: '3306'));

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Error: ' . $e->getMessage());
}

require_once __DIR__ . '/auth.php';
