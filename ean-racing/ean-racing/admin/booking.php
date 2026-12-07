<?php require_once __DIR__ . '/_layout.php';
$statusList = ['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai', 'Dibatalkan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0);
    if (($_POST['aksi'] ?? '') === 'hapus') { hapus_aman($pdo, 'DELETE FROM booking WHERE id_booking = ?', $id, 'Booking dihapus.'); }
    else {
        $st = $_POST['status'] ?? ''; $mk = (int)($_POST['id_mekanik'] ?? 0) ?: null;
        if (in_array($st, $statusList, true)) { $pdo->prepare('UPDATE booking SET status=?, id_mekanik=? WHERE id_booking=?')->execute([$st, $mk, $id]); flash('Booking diperbarui.'); }
    }
    redirect('booking.php?' . http_build_query(['status' => $_GET['status'] ?? '']));
}
$f = $_GET['status'] ?? '';
$sql = 'SELECT b.*, p.nama AS pelanggan, p.no_hp, l.nama AS layanan FROM booking b JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan)';
$args = []; if (in_array($f, $statusList, true)) { $sql .= ' WHERE b.status = ?'; $args[] = $f; }
$q = $pdo->prepare($sql . ' ORDER BY b.tanggal DESC, b.id_booking DESC'); $q->execute($args); $rows = $q->fetchAll();
$mek = $pdo->query('SELECT id_mekanik, nama FROM mekanik WHERE aktif = 1')->fetchAll();
admin_head('Booking servis', 'booking'); ?>
<div class="bar"><form method="get"><select class="inp" name="status" style="width:200px"><option value="">Semua status</option><?php foreach ($statusList as $s): ?><option <?= $f === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button class="btn ghost">Filter</button></form></div>
<table class="t"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Jadwal</th><th>Mekanik &amp; status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td class="k"><?= e($r['kode']) ?></td><td><b><?= e($r['pelanggan']) ?></b><br><span class="mu"><?= e($r['no_hp']) ?> · <?= e($r['jenis_motor']) ?></span></td><td><?= e($r['layanan']) ?><br><span class="mu"><?= e($r['keluhan']) ?></span></td><td class="m"><?= e($r['tanggal']) ?><br><?= e($r['waktu']) ?></td>
<td><form method="post" class="act"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id_booking'] ?>">
<select class="inp" name="id_mekanik" style="width:140px"><option value="">- mekanik -</option><?php foreach ($mek as $m): ?><option value="<?= $m['id_mekanik'] ?>" <?= $r['id_mekanik'] == $m['id_mekanik'] ? 'selected' : '' ?>><?= e($m['nama']) ?></option><?php endforeach; ?></select>
<select class="inp" name="status" style="width:140px"><?php foreach ($statusList as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button class="btn sm">Simpan</button></form></td>
<td><form method="post" onsubmit="return confirm('Hapus booking ini?')"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_booking'] ?>"><button class="btn sm danger">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="mu">Belum ada booking.</td></tr><?php endif; ?></tbody></table><?php admin_foot();
