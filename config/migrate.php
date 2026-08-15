<?php
require_once __DIR__ . '/db.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS berita (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        isi TEXT,
        tanggal DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS galeri (
        id INT AUTO_INCREMENT PRIMARY KEY,
        caption VARCHAR(255) NOT NULL,
        filename VARCHAR(255) NOT NULL,
        urutan INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS dusun (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nomor INT NOT NULL,
        label_romawi VARCHAR(10) NOT NULL,
        nama_kadus VARCHAR(100) NOT NULL DEFAULT ''
    ) ENGINE=InnoDB");

    $count = (int)$pdo->query("SELECT COUNT(*) FROM dusun")->fetchColumn();
    if ($count === 0) {
        $dusunData = [
            ['I','Arianto'],['II','Sarmadiono'],['III','Sutrisno'],['IV','Ngatemin'],
            ['V','Sumardi'],['VI','Dasrizal'],['VII','Tri Purwanto'],['VIII','Eka Syahputra'],
            ['IX','Abdul Rahman'],['X','Amjah'],['XI','Jono Santoso'],['XII','Saharuddin'],
            ['XIII','Halomoan MTD'],['XIV','M. Masrik'],['XV','M. Asnawi'],['XVI','Lokot M.S'],
            ['XVII','Suprianto'],['XVIII','Salidin Maha'],['XIX','M. Hanafi'],['XX','Warsito']
        ];
        $stmtD = $pdo->prepare("INSERT INTO dusun (nomor, label_romawi, nama_kadus) VALUES (?, ?, ?)");
        foreach ($dusunData as $i => $d) {
            $stmtD->execute([$i + 1, $d[0], $d[1]]);
        }
    }

    echo "Tabel berita, galeri, dan dusun berhasil dibuat!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
