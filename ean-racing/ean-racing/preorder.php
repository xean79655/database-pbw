<?php
require_once __DIR__ . '/includes/db.php';
$id = (int)($_GET['id'] ?? $_POST['id_sparepart'] ?? 0);
$q = $pdo->prepare('SELECT * FROM sparepart WHERE id_sparepart = ?'); $q->execute([$id]);
$sp = $q->fetch();
if (!$sp) { http_response_code(404); exit('Sparepart tidak ditemukan.'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? ''); $hp = preg_replace('/[^0-9+]/', '', $_POST['no_hp'] ?? '');
    $jml = (int)($_POST['jumlah'] ?? 0); $cat = trim($_POST['catatan'] ?? '');
    if ($nama === '' || !preg_match('/^\+?[0-9]{8,15}$/', $hp) || $jml < 1 || $jml > 20) {
        $error = 'Periksa kembali nama, nomor HP, dan jumlah (1-20).';
    } else {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO pelanggan (nama, no_hp) VALUES (?, ?) ON DUPLICATE KEY UPDATE nama = VALUES(nama)')->execute([$nama, $hp]);
            $s = $pdo->prepare('SELECT id_pelanggan FROM pelanggan WHERE no_hp = ?'); $s->execute([$hp]);
            $kode = kode_unik('PO'); $dp = (int)ceil($sp['harga'] * $jml * 0.3);
            $pdo->prepare('INSERT INTO preorder (kode, id_pelanggan, id_sparepart, jumlah, dp, catatan) VALUES (?,?,?,?,?,?)')
                ->execute([$kode, $s->fetchColumn(), $id, $jml, $dp, $cat ?: null]);
            $pdo->commit();
            redirect(base() . '/cek.php?kode=' . urlencode($kode) . '&baru=1');
        } catch (PDOException $e) { $pdo->rollBack(); error_log($e->getMessage()); $error = 'Pre-order gagal disimpan.'; }
    }
}
$judul = 'Pre-order'; require __DIR__ . '/includes/header.php';
?>
<main class="page"><div class="wrap" style="max-width:720px">
<div class="eyebrow">Pre-order sparepart</div><h1><?= e($sp['nama']) ?></h1>
<?php if ($error): ?><div class="flash flash-err"><?= e($error) ?></div><?php endif; ?>
<p class="mu">Harga <?= rupiah($sp['harga']) ?> / <?= e($sp['satuan']) ?> · Estimasi tiba <?= e($sp['estimasi_po']) ?> · DP 30% dibayar setelah dikonfirmasi bengkel.</p>
<form method="post" class="panel"><?= csrf_field() ?><input type="hidden" name="id_sparepart" value="<?= $id ?>">
<div class="f2"><div><span class="lab">Nama</span><input class="inp" name="nama" required maxlength="80" value="<?= e($_POST['nama'] ?? '') ?>"></div><div><span class="lab">No. HP / WhatsApp</span><input class="inp" name="no_hp" required value="<?= e($_POST['no_hp'] ?? '') ?>"></div></div>
<div class="f2"><div><span class="lab">Jumlah</span><input class="inp" type="number" name="jumlah" min="1" max="20" value="<?= e($_POST['jumlah'] ?? 1) ?>" id="jml"></div><div><span class="lab">DP 30%</span><input class="inp" id="dp" readonly></div></div>
<span class="lab">Catatan (tipe motor, tahun)</span><input class="inp" name="catatan" maxlength="255" value="<?= e($_POST['catatan'] ?? '') ?>">
<p><button class="btn">Kirim pre-order ↗</button></p></form></div></main>
<script>var h=<?= (int)$sp['harga'] ?>,j=document.getElementById('jml'),d=document.getElementById('dp');function u(){d.value='Rp'+Math.ceil(h*j.value*0.3).toLocaleString('id-ID')}j.oninput=u;u();</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
