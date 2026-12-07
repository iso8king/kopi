<?php
$sql = file_get_contents(__DIR__ . '/coffee_corner_sqlite.sql');
$db = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

// PDO::exec hanya bisa 1 statement per panggilan -> pecah per statement
foreach (array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $sql))) as $stmt) {
    // buang baris komentar dulu, baru cek isi
    $stmt = preg_replace('/^--.*$/m', '', $stmt);
    $stmt = trim($stmt);
    if ($stmt === '' || str_starts_with($stmt, 'BEGIN') || str_starts_with($stmt, 'COMMIT') || str_starts_with($stmt, 'PRAGMA')) {
        continue; // skip komentar / transaksi manual (PDO sqlite auto-commit)
    }
    try {
        $db->exec($stmt);
    } catch (Throwable $e) {
        fwrite(STDERR, "GAGAL:\n" . substr($stmt, 0, 200) . "\n---\n");
        throw $e;
    }
}
echo "Import OK\n";
foreach ($db->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name") as $r) {
    echo "table: {$r['name']}\n";
}
foreach (['users', 'menus', 'categories', 'orders', 'order_items', 'migrations'] as $t) {
    echo "$t: " . $db->query("SELECT count(*) FROM $t")->fetchColumn() . " rows\n";
}
