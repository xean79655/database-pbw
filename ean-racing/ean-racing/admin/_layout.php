<?php
require_once __DIR__ . '/../includes/db.php';
require_admin();
function admin_head(string $judul, string $aktif): void {
    $b = base(); $m = ['index' => 'Dashboard', 'booking' => 'Booking', 'preorder' => 'Pre-order', 'layanan' => 'Layanan', 'sparepart' => 'Sparepart', 'mekanik' => 'Mekanik'];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($judul) . ' | Admin</title>'
       . '<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">'
       . '<link rel="stylesheet" href="' . $b . '/assets/css/app.css"></head><body><div class="adm"><aside><a class="logo" href="' . $b . '/index.php"><i style="color:var(--or);font-style:normal">///</i> ' . e(APP_NAME) . '</a>';
    foreach ($m as $k => $v) echo '<a class="' . ($aktif === $k ? 'on' : '') . '" href="' . $b . '/admin/' . $k . '.php">' . $v . '</a>';
    echo '<a class="out" href="' . $b . '/admin/logout.php">Keluar</a></aside><main><h1>' . e($judul) . '</h1>' . flash();
}
function admin_foot(): void { echo '</main></div></body></html>'; }
function kategori_list(PDO $pdo): array { return $pdo->query('SELECT * FROM kategori ORDER BY id_kategori')->fetchAll(); }
// Hapus aman: tangkap pelanggaran foreign key
function hapus_aman(PDO $pdo, string $sql, int $id, string $pesan): void {
    try { $pdo->prepare($sql)->execute([$id]); flash($pesan); }
    catch (PDOException $e) { flash($e->getCode() === '23000' ? 'Data tidak bisa dihapus karena masih dipakai data lain.' : 'Gagal menghapus data.', 'err'); }
}
