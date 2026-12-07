<?php
require_once __DIR__ . '/includes/db.php';
$kode = strtoupper(trim($_GET['kode'] ?? ''));
$data = null; $tipe = '';
if ($kode !== '') {
    $q = $pdo->prepare('SELECT b.*, p.nama AS pelanggan, l.nama AS item, m.nama AS mekanik FROM booking b JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan) LEFT JOIN mekanik m USING(id_mekanik) WHERE b.kode = ?');
    $q->execute([$kode]); $data = $q->fetch(); $tipe = 'booking';
    if (!$data) {
        $q = $pdo->prepare('SELECT o.*, p.nama AS pelanggan, s.nama AS item FROM preorder o JOIN pelanggan p USING(id_pelanggan) JOIN sparepart s USING(id_sparepart) WHERE o.kode = ?');
        $q->execute([$kode]); $data = $q->fetch(); $tipe = 'preorder';
    }
}
$judul = 'Cek Status'; require __DIR__ . '/includes/header.php';
?>
<main class="page"><div class="wrap" style="max-width:720px">
<div class="eyebrow">Cek status</div><h1>Lacak pesanan.</h1>
<?php if (!empty($_GET['baru']) && $data): ?><div class="flash flash-ok">Tersimpan. Catat kode <b><?= e($kode) ?></b>, lalu konfirmasi lewat WhatsApp.</div><?php endif; ?>
<form method="get" class="bar"><input class="inp" name="kode" placeholder="Contoh: BK-A1B2C atau PO-X9Y8Z" value="<?= e($kode) ?>" required><button class="btn">Cari</button></form>
<?php if ($kode !== '' && !$data): ?><div class="flash flash-err">Kode tidak ditemukan.</div><?php endif; ?>
<?php if ($data): ?><table class="t"><tbody>
<tr><td class="k">Kode</td><td><?= e($data['kode']) ?> (<?= $tipe === 'booking' ? 'Booking servis' : 'Pre-order' ?>)</td></tr>
<tr><td class="k">Pelanggan</td><td><?= e($data['pelanggan']) ?></td></tr>
<tr><td class="k"><?= $tipe === 'booking' ? 'Layanan' : 'Sparepart' ?></td><td><?= e($data['item']) ?></td></tr>
<?php if ($tipe === 'booking'): ?><tr><td class="k">Jadwal</td><td><?= e($data['tanggal']) ?> · <?= e($data['waktu']) ?></td></tr><tr><td class="k">Mekanik</td><td><?= e($data['mekanik'] ?? 'Belum ditentukan') ?></td></tr>
<?php else: ?><tr><td class="k">Jumlah / DP</td><td><?= (int)$data['jumlah'] ?> pcs · DP <?= rupiah($data['dp']) ?></td></tr><?php endif; ?>
<tr><td class="k">Status</td><td><span class="badge b-<?= e($data['status']) ?>"><?= e($data['status']) ?></span></td></tr></tbody></table>
<p><a class="btn" target="_blank" rel="noopener" href="https://wa.me/<?= BENGKEL_WA ?>?text=<?= rawurlencode('Halo ' . APP_NAME . ', saya mau konfirmasi ' . $data['kode']) ?>">Lanjut ke WhatsApp ↗</a></p><?php endif; ?>
</div></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
