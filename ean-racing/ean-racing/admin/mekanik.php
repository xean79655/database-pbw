<?php require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus') {
        $id = (int)$_POST['id']; $f = $pdo->prepare('SELECT foto FROM mekanik WHERE id_mekanik=?'); $f->execute([$id]); $foto = $f->fetchColumn();
        $pdo->prepare('DELETE FROM mekanik WHERE id_mekanik=?')->execute([$id]);   // booking terkait: id_mekanik jadi NULL
        hapus_foto($foto); flash('Mekanik dihapus.'); redirect('mekanik.php');
    }
    try {
        $foto = upload_foto('foto');
        $v = [trim($_POST['nama']), trim($_POST['peran']), trim($_POST['keahlian']), trim($_POST['deskripsi']), isset($_POST['aktif']) ? 1 : 0];
        if ($v[0] === '' || $v[1] === '') throw new RuntimeException('Nama dan peran wajib diisi.');
        if ($aksi === 'tambah') { $pdo->prepare('INSERT INTO mekanik (nama,peran,keahlian,deskripsi,aktif,foto) VALUES (?,?,?,?,?,?)')->execute([...$v, $foto]); flash('Mekanik ditambahkan.'); }
        else {
            $id = (int)$_POST['id'];
            if ($foto) $pdo->prepare('UPDATE mekanik SET foto=? WHERE id_mekanik=?')->execute([$foto, $id]);
            $pdo->prepare('UPDATE mekanik SET nama=?,peran=?,keahlian=?,deskripsi=?,aktif=? WHERE id_mekanik=?')->execute([...$v, $id]); flash('Mekanik diperbarui.');
        }
    } catch (RuntimeException $e) { flash($e->getMessage(), 'err'); } catch (PDOException $e) { error_log($e->getMessage()); flash('Gagal menyimpan.', 'err'); }
    redirect('mekanik.php');
}
$edit = null;
if (isset($_GET['edit'])) { $q = $pdo->prepare('SELECT * FROM mekanik WHERE id_mekanik=?'); $q->execute([(int)$_GET['edit']]); $edit = $q->fetch(); }
$rows = $pdo->query('SELECT * FROM mekanik ORDER BY id_mekanik')->fetchAll();
admin_head('Mekanik', 'mekanik'); ?>
<form method="post" enctype="multipart/form-data" class="panel fgrid" style="margin-bottom:24px"><?= csrf_field() ?><input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>"><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id_mekanik'] ?>"><?php endif; ?>
<div><label>Nama</label><input class="inp" name="nama" required maxlength="80" value="<?= e($edit['nama'] ?? '') ?>"></div>
<div><label>Peran</label><input class="inp" name="peran" required maxlength="40" value="<?= e($edit['peran'] ?? '') ?>"></div>
<div class="full"><label>Keahlian (pisahkan dengan " / ")</label><input class="inp" name="keahlian" maxlength="120" value="<?= e($edit['keahlian'] ?? '') ?>"></div>
<div class="full"><label>Deskripsi</label><input class="inp" name="deskripsi" maxlength="200" value="<?= e($edit['deskripsi'] ?? '') ?>"></div>
<div><label>Foto</label><input class="inp" type="file" name="foto" accept="image/jpeg,image/png,image/webp"></div>
<div><label>&nbsp;</label><label style="padding-top:10px"><input type="checkbox" name="aktif" <?= !$edit || $edit['aktif'] ? 'checked' : '' ?>> Aktif</label></div>
<div class="full act"><button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah mekanik' ?></button><?php if ($edit): ?><a class="btn ghost" href="mekanik.php">Batal</a><?php endif; ?></div></form>
<table class="t"><thead><tr><th>Nama</th><th>Peran</th><th>Keahlian</th><th>Aktif</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['nama']) ?></b></td><td><?= e($r['peran']) ?></td><td class="m"><?= e($r['keahlian']) ?></td><td><?= $r['aktif'] ? 'Ya' : 'Tidak' ?></td>
<td class="act"><a class="btn sm ghost" href="?edit=<?= $r['id_mekanik'] ?>">Ubah</a><form method="post" onsubmit="return confirm('Hapus mekanik ini?')"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_mekanik'] ?>"><button class="btn sm danger">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table><?php admin_foot();
