<?php
require_once __DIR__ . '/db.php';
try {
    $pdo->exec("ALTER TABLE berita ADD COLUMN gambar VARCHAR(255) NULL AFTER isi");
    echo "Kolom gambar berhasil ditambahkan!";
} catch (Exception $e) {
    echo "Note: " . $e->getMessage();
}
