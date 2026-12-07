<?php
require_once __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base() . '/index.php');
csrf_check();

// Validasi input
$nama   = trim($_POST['nama'] ?? '');
$no_hp  = preg_replace('/[^0-9+]/', '', $_POST['no_hp'] ?? '');
$motor  = $_POST['jenis_motor'] ?? '';
$waktu  = $_POST['waktu'] ?? '';
$tgl    = $_POST['tanggal'] ?? '';
$id_lay = (int)($_POST['id_layanan'] ?? 0);
$keluh  = trim($_POST['keluhan'] ?? '');
$tglOk  = DateTime::createFromFormat('Y-m-d', $tgl);

$err = [];
if ($nama === '' || mb_strlen($nama) > 80) $err[] = 'Nama wajib diisi (maks. 80 karakter).';
if (!preg_match('/^\+?[0-9]{8,15}$/', $no_hp)) $err[] = 'Nomor HP tidak valid.';
if (!in_array($motor, ['Skuter matik', 'Motor bebek / sport'], true)) $err[] = 'Jenis motor tidak valid.';
if (!in_array($waktu, ['Pagi (08:30-11:30)', 'Siang (13:00-16:00)'], true)) $err[] = 'Waktu tidak valid.';
if (!$tglOk || $tglOk->format('Y-m-d') < date('Y-m-d')) $err[] = 'Tanggal tidak boleh sebelum hari ini.';
$cek = $pdo->prepare('SELECT 1 FROM layanan WHERE id_layanan = ? AND aktif = 1'); $cek->execute([$id_lay]);
if (!$cek->fetch()) $err[] = 'Layanan tidak tersedia.';

if ($err) { flash(implode(' ', $err), 'err'); redirect(base() . '/index.php#booking'); }

try {
    $pdo->beginTransaction();
    // pelanggan unik berdasarkan no_hp
    $pdo->prepare('INSERT INTO pelanggan (nama, no_hp) VALUES (?, ?) ON DUPLICATE KEY UPDATE nama = VALUES(nama)')->execute([$nama, $no_hp]);
    $q = $pdo->prepare('SELECT id_pelanggan FROM pelanggan WHERE no_hp = ?'); $q->execute([$no_hp]);
    $idp = (int)$q->fetchColumn();
    $kode = kode_unik('BK');
    $pdo->prepare('INSERT INTO booking (kode, id_pelanggan, id_layanan, jenis_motor, waktu, tanggal, keluhan) VALUES (?,?,?,?,?,?,?)')
        ->execute([$kode, $idp, $id_lay, $motor, $waktu, $tglOk->format('Y-m-d'), $keluh ?: null]);
    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack(); error_log($e->getMessage());
    flash('Booking gagal disimpan. Coba lagi.', 'err'); redirect(base() . '/index.php#booking');
}
redirect(base() . '/cek.php?kode=' . urlencode($kode) . '&baru=1');
