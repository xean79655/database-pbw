<?php require_once __DIR__ . '/_layout.php';
$statusList = ['Menunggu DP', 'Dipesan ke supplier', 'Barang tiba', 'Diambil', 'Dibatalkan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0);
    if (($_POST['aksi'] ?? '') === 'hapus') { hapus_aman($pdo, 'DELETE FROM preorder WHERE id_preorder = ?', $id, 'Pre-order dihapus.'); }
    elseif (in_array($_POST['status'] ?? '', $statusList, true)) { $pdo->prepare('UPDATE preorder SET status=? WHERE id_preorder=?')->execute([$_POST['status'], $id]); flash('Status pre-order diperbarui.'); }
    redirect('preorder.php');
}
$rows = $pdo->query('SELECT o.*, p.nama AS pelanggan, p.no_hp, s.nama AS sparepart, s.estimasi_po FROM preorder o JOIN pelanggan p USING(id_pelanggan) JOIN sparepart s USING(id_sparepart) ORDER BY o.id_preorder DESC')->fetchAll();
admin_head('Pre-order sparepart', 'preorder'); ?>
<table class="t"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Sparepart</th><th>DP</th><th>Estimasi</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td class="k"><?= e($r['kode']) ?></td><td><b><?= e($r['pelanggan']) ?></b><br><span class="mu"><?= e($r['no_hp']) ?></span></td><td><?= e($r['sparepart']) ?> ×<?= (int)$r['jumlah'] ?><br><span class="mu"><?= e($r['catatan']) ?></span></td><td class="p"><?= rupiah($r['dp']) ?></td><td class="m"><?= e($r['estimasi_po']) ?></td>
<td><form method="post" class="act"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id_preorder'] ?>"><select class="inp" name="status" style="width:170px"><?php foreach ($statusList as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button class="btn sm">Simpan</button></form></td>
<td><form method="post" onsubmit="return confirm('Hapus pre-order ini?')"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_preorder'] ?>"><button class="btn sm danger">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="mu">Belum ada pre-order.</td></tr><?php endif; ?></tbody></table><?php admin_foot();
