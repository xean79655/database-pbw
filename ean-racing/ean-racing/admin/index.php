<?php require_once __DIR__ . '/_layout.php';
$n = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$c = [['Booking hari ini', $n("SELECT COUNT(*) FROM booking WHERE tanggal = CURDATE()")], ['Menunggu konfirmasi', $n("SELECT COUNT(*) FROM booking WHERE status='Menunggu'")],
      ['Pre-order aktif', $n("SELECT COUNT(*) FROM preorder WHERE status IN ('Menunggu DP','Dipesan ke supplier','Barang tiba')")], ['Stok menipis (≤3)', $n("SELECT COUNT(*) FROM sparepart WHERE stok <= 3")]];
$last = $pdo->query("SELECT b.kode, p.nama, l.nama AS layanan, b.tanggal, b.status FROM booking b JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan) ORDER BY b.id_booking DESC LIMIT 6")->fetchAll();
admin_head('Dashboard', 'index'); ?>
<div class="cards"><?php foreach ($c as [$l, $v]): ?><div class="card"><span class="mono mu"><?= e($l) ?></span><b><?= $v ?></b></div><?php endforeach; ?></div>
<h3 style="font-size:28px;margin-bottom:12px">Booking terbaru</h3>
<table class="t"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>
<?php foreach ($last as $r): ?><tr><td class="k"><?= e($r['kode']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['layanan']) ?></td><td class="m"><?= e($r['tanggal']) ?></td><td><span class="badge b-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table><?php admin_foot();
