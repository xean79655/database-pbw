<?php require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus') { hapus_aman($pdo, 'DELETE FROM layanan WHERE id_layanan = ?', (int)$_POST['id'], 'Layanan dihapus.'); redirect('layanan.php'); }
    $v = [(int)$_POST['id_kategori'], trim($_POST['kode']), trim($_POST['nama']), trim($_POST['detail']), trim($_POST['durasi']) ?: null,
          $_POST['harga_mulai'] !== '' ? (int)$_POST['harga_mulai'] : null, isset($_POST['aktif']) ? 1 : 0];
    if ($v[1] === '' || $v[2] === '' || $v[3] === '') { flash('Kode, nama, dan detail wajib diisi.', 'err'); redirect('layanan.php'); }
    try {
        if ($aksi === 'tambah') { $pdo->prepare('INSERT INTO layanan (id_kategori,kode,nama,detail,durasi,harga_mulai,aktif) VALUES (?,?,?,?,?,?,?)')->execute($v); flash('Layanan ditambahkan.'); }
        else { $pdo->prepare('UPDATE layanan SET id_kategori=?,kode=?,nama=?,detail=?,durasi=?,harga_mulai=?,aktif=? WHERE id_layanan=?')->execute([...$v, (int)$_POST['id']]); flash('Layanan diperbarui.'); }
    } catch (PDOException $e) { flash($e->getCode() === '23000' ? 'Kode layanan sudah dipakai.' : 'Gagal menyimpan.', 'err'); }
    redirect('layanan.php');
}
$edit = null;
if (isset($_GET['edit'])) { $q = $pdo->prepare('SELECT * FROM layanan WHERE id_layanan = ?'); $q->execute([(int)$_GET['edit']]); $edit = $q->fetch(); }
$cari = trim($_GET['q'] ?? '');
$q = $pdo->prepare('SELECT l.*, k.nama AS kategori FROM layanan l JOIN kategori k USING(id_kategori) WHERE l.nama LIKE ? OR l.kode LIKE ? ORDER BY l.kode');
$q->execute(["%$cari%", "%$cari%"]); $rows = $q->fetchAll();
admin_head('Layanan', 'layanan'); ?>
<form method="post" class="panel fgrid" style="margin-bottom:24px"><?= csrf_field() ?><input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>"><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id_layanan'] ?>"><?php endif; ?>
<div><label>Kategori</label><select class="inp" name="id_kategori"><?php foreach (kategori_list($pdo) as $k): ?><option value="<?= $k['id_kategori'] ?>" <?= ($edit['id_kategori'] ?? 0) == $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option><?php endforeach; ?></select></div>
<div><label>Kode</label><input class="inp" name="kode" required maxlength="10" value="<?= e($edit['kode'] ?? '') ?>"></div>
<div><label>Nama</label><input class="inp" name="nama" required maxlength="80" value="<?= e($edit['nama'] ?? '') ?>"></div>
<div><label>Durasi</label><input class="inp" name="durasi" maxlength="30" value="<?= e($edit['durasi'] ?? '') ?>"></div>
<div class="full"><label>Detail</label><input class="inp" name="detail" required maxlength="160" value="<?= e($edit['detail'] ?? '') ?>"></div>
<div><label>Harga mulai (kosong = quote)</label><input class="inp" type="number" min="0" name="harga_mulai" value="<?= e($edit['harga_mulai'] ?? '') ?>"></div>
<div><label>&nbsp;</label><label style="padding-top:10px"><input type="checkbox" name="aktif" <?= !$edit || $edit['aktif'] ? 'checked' : '' ?>> Aktif ditampilkan</label></div>
<div class="full act"><button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah layanan' ?></button><?php if ($edit): ?><a class="btn ghost" href="layanan.php">Batal</a><?php endif; ?></div></form>
<div class="bar"><form method="get"><input class="inp" name="q" placeholder="Cari nama / kode" value="<?= e($cari) ?>"><button class="btn ghost">Cari</button></form></div>
<table class="t"><thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aktif</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td class="k"><?= e($r['kode']) ?></td><td><b><?= e($r['nama']) ?></b></td><td><?= e($r['kategori']) ?></td><td class="p"><?= $r['harga_mulai'] ? rupiah($r['harga_mulai']) : 'Quote' ?></td><td><?= $r['aktif'] ? 'Ya' : 'Tidak' ?></td>
<td class="act"><a class="btn sm ghost" href="?edit=<?= $r['id_layanan'] ?>">Ubah</a><form method="post" onsubmit="return confirm('Hapus layanan ini?')"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_layanan'] ?>"><button class="btn sm danger">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="mu">Tidak ada data.</td></tr><?php endif; ?></tbody></table><?php admin_foot();
