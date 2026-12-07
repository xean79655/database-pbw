<?php require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus') {
        $id = (int)$_POST['id']; $f = $pdo->prepare('SELECT foto FROM sparepart WHERE id_sparepart=?'); $f->execute([$id]); $foto = $f->fetchColumn();
        try { $pdo->prepare('DELETE FROM sparepart WHERE id_sparepart=?')->execute([$id]); hapus_foto($foto); flash('Sparepart dihapus.'); }
        catch (PDOException $e) { flash($e->getCode() === '23000' ? 'Tidak bisa dihapus: masih ada pre-order terkait.' : 'Gagal menghapus.', 'err'); }
        redirect('sparepart.php');
    }
    try {
        $foto = upload_foto('foto');
        $v = [(int)$_POST['id_kategori'], trim($_POST['nama']), trim($_POST['jenis']), trim($_POST['satuan']), max(0, (int)$_POST['harga']), max(0, (int)$_POST['stok']), trim($_POST['estimasi_po'])];
        if ($v[1] === '' || $v[2] === '' || $v[3] === '') throw new RuntimeException('Nama, jenis, dan satuan wajib diisi.');
        if ($aksi === 'tambah') { $pdo->prepare('INSERT INTO sparepart (id_kategori,nama,jenis,satuan,harga,stok,estimasi_po,foto) VALUES (?,?,?,?,?,?,?,?)')->execute([...$v, $foto]); flash('Sparepart ditambahkan.'); }
        else {
            $id = (int)$_POST['id'];
            if ($foto) { $o = $pdo->prepare('SELECT foto FROM sparepart WHERE id_sparepart=?'); $o->execute([$id]); hapus_foto($o->fetchColumn()); $pdo->prepare('UPDATE sparepart SET foto=? WHERE id_sparepart=?')->execute([$foto, $id]); }
            $pdo->prepare('UPDATE sparepart SET id_kategori=?,nama=?,jenis=?,satuan=?,harga=?,stok=?,estimasi_po=? WHERE id_sparepart=?')->execute([...$v, $id]); flash('Sparepart diperbarui.');
        }
    } catch (RuntimeException $e) { flash($e->getMessage(), 'err'); } catch (PDOException $e) { error_log($e->getMessage()); flash('Gagal menyimpan.', 'err'); }
    redirect('sparepart.php');
}
$edit = null;
if (isset($_GET['edit'])) { $q = $pdo->prepare('SELECT * FROM sparepart WHERE id_sparepart=?'); $q->execute([(int)$_GET['edit']]); $edit = $q->fetch(); }
$cari = trim($_GET['q'] ?? '');
$q = $pdo->prepare('SELECT s.*, k.nama AS kategori FROM sparepart s JOIN kategori k USING(id_kategori) WHERE s.nama LIKE ? OR s.jenis LIKE ? ORDER BY s.id_sparepart DESC');
$q->execute(["%$cari%", "%$cari%"]); $rows = $q->fetchAll();
admin_head('Sparepart', 'sparepart'); ?>
<form method="post" enctype="multipart/form-data" class="panel fgrid" style="margin-bottom:24px"><?= csrf_field() ?><input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>"><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id_sparepart'] ?>"><?php endif; ?>
<div><label>Nama</label><input class="inp" name="nama" required maxlength="80" value="<?= e($edit['nama'] ?? '') ?>"></div>
<div><label>Kategori</label><select class="inp" name="id_kategori"><?php foreach (kategori_list($pdo) as $k): ?><option value="<?= $k['id_kategori'] ?>" <?= ($edit['id_kategori'] ?? 0) == $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option><?php endforeach; ?></select></div>
<div><label>Jenis</label><input class="inp" name="jenis" required maxlength="40" value="<?= e($edit['jenis'] ?? '') ?>"></div>
<div><label>Satuan</label><input class="inp" name="satuan" required maxlength="30" value="<?= e($edit['satuan'] ?? '') ?>"></div>
<div><label>Harga (Rp)</label><input class="inp" type="number" min="0" name="harga" required value="<?= e($edit['harga'] ?? '') ?>"></div>
<div><label>Stok</label><input class="inp" type="number" min="0" name="stok" required value="<?= e($edit['stok'] ?? 0) ?>"></div>
<div><label>Estimasi pre-order</label><input class="inp" name="estimasi_po" maxlength="30" value="<?= e($edit['estimasi_po'] ?? '5-7 hari') ?>"></div>
<div><label>Foto sparepart (JPG/PNG/WEBP, maks 2 MB)</label><input class="inp" type="file" name="foto" accept="image/jpeg,image/png,image/webp"></div>
<div class="full act"><button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah sparepart' ?></button><?php if ($edit): ?><a class="btn ghost" href="sparepart.php">Batal</a><?php endif; ?></div></form>
<div class="bar"><form method="get"><input class="inp" name="q" placeholder="Cari nama / jenis" value="<?= e($cari) ?>"><button class="btn ghost">Cari</button></form></div>
<table class="t"><thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?php if ($r['foto']): ?><img class="thumb" src="../uploads/<?= e($r['foto']) ?>" alt=""><?php endif; ?></td><td><b><?= e($r['nama']) ?></b><br><span class="mu"><?= e($r['jenis']) ?></span></td><td><?= e($r['kategori']) ?></td><td class="p"><?= rupiah($r['harga']) ?></td><td><?= $r['stok'] > 0 ? (int)$r['stok'] : '<span class="badge b-Menunggu">Pre-order</span>' ?></td>
<td class="act"><a class="btn sm ghost" href="?edit=<?= $r['id_sparepart'] ?>">Ubah</a><form method="post" onsubmit="return confirm('Hapus sparepart ini?')"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_sparepart'] ?>"><button class="btn sm danger">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="mu">Tidak ada data.</td></tr><?php endif; ?></tbody></table><?php admin_foot();
