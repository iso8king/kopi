<?php

/**
 * Import coffee_corner_sqlite.sql ke database SQLite.
 * Dipanggil dari docker/entrypoint.sh. Skip jika tabel users sudah ada
 * (agar data yang sudah ada di volume tidak ditimpa).
 */

$sqlFile = __DIR__ . '/../coffee_corner_sqlite.sql';
$dbPath = __DIR__ . '/../database/database.sqlite';

if (!file_exists($dbPath)) {
    touch($dbPath);
}

$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetchAll();
if (!empty($tables)) {
    echo "DB sudah ada (tabel users ditemukan), skip import.\n";
    exit(0);
}

echo "Import database awal dari coffee_corner_sqlite.sql...\n";
$sql = file_get_contents($sqlFile);

// PDO::exec hanya bisa 1 statement per panggilan -> pecah per statement
foreach (array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $sql))) as $stmt) {
    // buang baris komentar dulu, baru cek isi
    $stmt = preg_replace('/^--.*$/m', '', $stmt);
    $stmt = trim($stmt);
    if ($stmt === '' || str_starts_with($stmt, 'BEGIN') || str_starts_with($stmt, 'COMMIT') || str_starts_with($stmt, 'PRAGMA')) {
        continue; // skip komentar / transaksi manual (PDO sqlite auto-commit)
    }
    $db->exec($stmt);
}

echo "Import selesai.\n";
