<?php
/**
 * SI KLIPPA — Koneksi Database (PDO)
 * Pastikan XAMPP (Apache + MySQL) sudah berjalan.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'siklippa');
define('DB_USER', 'root');
define('DB_PASS', '');       // default XAMPP — ganti jika sudah diatur password

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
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
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database "siklippa" sudah dibuat.');
}
