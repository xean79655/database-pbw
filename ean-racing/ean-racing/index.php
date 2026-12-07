<?php
require_once __DIR__ . '/includes/db.php';
$judul = 'Beranda';

// READ: data dinamis dari database
$daily   = $pdo->query("SELECT l.* FROM layanan l JOIN kategori k USING(id_kategori) WHERE k.kode='daily' AND l.aktif=1 ORDER BY l.kode")->fetchAll();
$race    = $pdo->query("SELECT l.* FROM layanan l JOIN kategori k USING(id_kategori) WHERE k.kode='race' AND l.aktif=1 ORDER BY l.kode")->fetchAll();
$layanan = $pdo->query("SELECT id_layanan, kode, nama FROM layanan WHERE aktif=1 ORDER BY kode")->fetchAll();
$stok    = $pdo->query("SELECT s.*, k.kode AS kat FROM sparepart s JOIN kategori k USING(id_kategori) ORDER BY s.id_sparepart")->fetchAll();
$crew    = $pdo->query("SELECT * FROM mekanik WHERE aktif=1 ORDER BY id_mekanik LIMIT 2")->fetchAll();

// Data contoh grafik dyno (ilustratif)
$rpm = ['4.00k','4.75k','5.50k','6.25k','7.00k','7.75k','8.50k','9.25k','10.00k'];
$lines = [
 ['hp_sesudah',  [6.5,8.5,11,13.5,16,17.2,18,18.4,17],'#ff4d00',''],
 ['hp_sebelum',  [5.8,7.7,9.3,11.5,13,14.5,15,14.8,13.5],'#9ca3af',''],
 ['nm_sesudah',  [11.8,13,14.3,15.2,15.8,15.5,15,14.3,12],'#ef4444','5 4'],
 ['nm_sebelum',  [10.4,11.5,12,12.8,13,13,12.3,11.3,9.5],'#6b7280','5 4'],
];
$px = fn($i) => 50 + $i * 80;          // sumbu X
$py = fn($v) => 250 - $v / 24 * 230;   // sumbu Y (0-24)

require __DIR__ . '/includes/header.php';
?>
<section class="hero"><div class="wrap">
  <div class="eyebrow">Bengkel motor independen di Banjarmasin</div>
  <div class="row"><h1><?= e(APP_NAME) ?></h1><div class="side"><h2>&amp; Uji Tenaga</h2><p><?= e(APP_TAG) ?></p></div></div>
</div></section>
<div class="wrap"><div class="modes">
  <div class="mode"><img src="<?= base() ?>/assets/img/hero-daily.jpg" alt=""><span class="tag">Servis harian</span>
    <div class="cap"><div><h2>Servis Harian</h2><p>Perawatan motor komuter, sesuai spesifikasi OEM.</p></div><a class="mono" href="#servis">Lihat daftar servis ↘</a></div></div>
  <div class="mode"><img src="<?= base() ?>/assets/img/hero-race.jpg" alt=""><span class="tag or">Bengkel balap</span>
    <div class="cap"><div><h2>Bengkel Balap</h2><p>Pemetaan ECU, rakit mesin, dan validasi di dyno.</p></div><a class="mono or" href="#balap">Lihat layanan tuning ↘</a></div></div>
</div></div>
<div class="wrap strip"><span><?= e(BENGKEL_ALAMAT) ?></span><span>Servis standar pabrik &nbsp;•&nbsp; Rakit mesin &nbsp;•&nbsp; Uji tenaga di dyno</span><a class="or" href="#modes">Gulir ke bawah ↓</a></div>

<section class="sec" id="modes"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Pilihan layanan</div><h2>Pilih layanan.</h2></div><p>Pilih perawatan harian untuk motor komuter, atau tuning untuk motor balap.</p></div>
  <div class="seg"><button data-mode="daily" class="on"><span>● &nbsp; Servis harian</span><span>Standar pabrik</span></button><button data-mode="race"><span>○ &nbsp; Tuning balap</span><span>Untuk sirkuit</span></button></div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="mcard on" data-card="daily"><h3>Andal untuk harian</h3><p>Setelan standar pabrik, tarikan halus, dan nyaman dipakai di jalan raya.</p><span class="mono or">TAHAN LAMA / NYAMAN / HEMAT BBM</span></div>
    <div class="mcard" data-card="race"><h3>Setelan untuk sirkuit</h3><p>Perbesar kapasitas mesin, atur ulang ECU (komputer motor), dan setel suspensi untuk sirkuit.</p><span class="mono or">PERBESAR MESIN / ATUR ECU / SETEL SUSPENSI</span></div>
  </div>
</div></section>

<section class="sec alt" id="servis"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Servis harian</div><h2>Menu servis harian</h2></div><p>Estimasi waktu dan harga awal. Biaya final dikonfirmasi sebelum pengerjaan.</p></div>
  <table class="t"><thead><tr><th>Kode</th><th>Pekerjaan dan keterangan</th><th>Durasi</th><th>Mulai dari</th></tr></thead><tbody>
  <?php foreach ($daily as $d): ?><tr><td class="k"><?= e($d['kode']) ?></td><td><b><?= e($d['nama']) ?></b> / <span class="mu"><?= e($d['detail']) ?></span></td><td class="m"><?= e($d['durasi']) ?></td><td class="p"><?= $d['harga_mulai'] ? rupiah($d['harga_mulai']) : 'Setelah diperiksa' ?></td></tr><?php endforeach; ?>
  <?php if (!$daily): ?><tr><td colspan="4" class="mu">Belum ada layanan harian.</td></tr><?php endif; ?>
  </tbody></table>
</div></section>

<section class="sec" id="balap"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Tuning balap</div><h2>Bengkel balap</h2></div><p>Pilih pekerjaan sesuai kelas balap, kondisi mesin, dan target tenaga.</p></div>
  <div class="g4">
  <?php foreach ($race as $r): ?><div class="card rcard"><span class="mono or"><?= e($r['kode']) ?> &nbsp;/&nbsp; TUNING</span><h3><?= e($r['nama']) ?></h3><p><?= e($r['detail']) ?></p>
    <div class="ft"><?= $r['harga_mulai'] ? 'Mulai ' . rupiah($r['harga_mulai']) : 'Harga setelah motor diperiksa' ?></div></div><?php endforeach; ?>
  </div>
</div></section>

<section class="sec alt"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Hasil uji tenaga</div><h2>Hasil, bukan tebakan.</h2></div><p>Contoh hasil uji motor 155 cc. Dyno adalah alat pengukur tenaga motor. Uji sebelum dan sesudah memakai gigi yang sama.</p></div>
  <div class="dyno"><div class="card"><div style="display:flex;justify-content:space-between" class="mono"><span>UJI DYNO &nbsp;/&nbsp; MOTOR BEBEK 155 CC</span><span class="mu">DATA CONTOH · GIGI 4</span></div>
    <div class="legend"><span style="color:#ff4d00">━ Tenaga (HP) sesudah</span><span>━ Tenaga (HP) sebelum</span><span style="color:#ef4444">┄ Torsi (Nm) sesudah</span><span>┄ Torsi (Nm) sebelum</span></div>
    <svg viewBox="0 0 740 300" width="100%" role="img" aria-label="Grafik dyno sebelum dan sesudah tuning" style="font:10px JetBrains Mono,monospace;fill:#a1a1aa">
      <?php for ($g = 0; $g <= 24; $g += 4): ?><line x1="50" x2="690" y1="<?= $py($g) ?>" y2="<?= $py($g) ?>" stroke="#2d2e34"/><text x="30" y="<?= $py($g) + 3 ?>"><?= $g ?></text><?php endfor; ?>
      <?php foreach ($rpm as $i => $t): ?><line x1="<?= $px($i) ?>" x2="<?= $px($i) ?>" y1="20" y2="250" stroke="#2d2e34"/><text x="<?= $px($i) - 14 ?>" y="270"><?= $t ?></text><?php endforeach; ?>
      <?php foreach ($lines as [$n, $vals, $c, $dash]): $pts = []; foreach ($vals as $i => $v) $pts[] = round($px($i), 1) . ',' . round($py($v), 1); ?>
      <polyline fill="none" stroke="<?= $c ?>" stroke-width="2.5" <?= $dash ? 'stroke-dasharray="' . $dash . '"' : '' ?> points="<?= implode(' ', $pts) ?>"/><?php endforeach; ?>
      <text x="330" y="292">PUTARAN MESIN (RPM)</text></svg></div>
    <div><div class="card stat" style="padding:22px"><span class="mono mu">TENAGA TERTINGGI</span><div class="big">18.4 HP</div><div class="row"><span>SEBELUM &nbsp;14.8 HP</span><span class="or">+24.3%</span></div></div>
      <div class="card stat" style="padding:22px"><span class="mono mu">TORSI TERTINGGI</span><div class="big">15.8 Nm</div><div class="row"><span>SEBELUM &nbsp;13.2 Nm</span><span class="or">+19.7%</span></div></div>
      <span class="mu" style="font-size:12px">Angka ilustratif, bukan jaminan hasil.</span></div></div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Area kerja</div><h2>Di balik pintu bengkel.</h2></div><p>Peralatan terpisah untuk perakitan mesin, servis umum, dan pekerjaan roda.</p></div>
  <div class="bays">
    <div class="bay big"><img src="<?= base() ?>/assets/img/bay-engine.jpg" alt="Meja rakit mesin"><div class="b"><span class="mono or">AREA 1 · MESIN</span><h3>Ruang rakit mesin yang bersih</h3><p>Meja rakit tertutup untuk pengukuran dan perakitan mesin.</p></div></div>
    <div class="bay wide"><img src="<?= base() ?>/assets/img/bay-lift.jpg" alt="Lift hidrolik" style="height:130px;object-position:center 70%"><div class="b"><span class="mono or">AREA 2 · SERVIS UMUM</span><h3>Dongkrak hidrolik</h3><p>Akses aman untuk inspeksi bagian bawah dan drivetrain.</p></div></div>
    <div class="bay"><img src="<?= base() ?>/assets/img/bay-ultrasonic.jpg" alt="Pembersih ultrasonik"><div class="b"><span class="mono or">AREA 3 · KOMPONEN</span><h3>Pembersih ultrasonik</h3><p>Pembersihan injektor dan komponen kecil.</p></div></div>
    <div class="bay"><img src="<?= base() ?>/assets/img/bay-tire.jpg" alt="Balancing ban"><div class="b"><span class="mono or">AREA 4 · RODA</span><h3>Balancing ban</h3><p>Penyelarasan roda setelah pemasangan ban.</p></div></div>
  </div>
</div></section>

<section class="sec alt" id="stok"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Sparepart dan oli</div><h2>Stok sparepart.</h2></div><p>Stok dari database. Barang kosong bisa di-pre-order dengan DP 30%.</p></div>
  <div class="fl"><button class="on" data-filter="all">Semua</button><button data-filter="daily">Harian</button><button data-filter="race">Balap</button><span class="cnt mono" id="cnt"><?= str_pad(count($stok), 2, '0', STR_PAD_LEFT) ?> item</span></div>
  <div class="g4">
  <?php foreach ($stok as $s): ?><div class="sp" data-kat="<?= e($s['kat']) ?>">
    <?php if ($s['foto']): ?><img src="<?= base() ?>/uploads/<?= e($s['foto']) ?>" alt="<?= e($s['nama']) ?>"><?php else: ?><div class="nof">FOTO BELUM ADA</div><?php endif; ?>
    <div class="b"><div class="r"><span><?= $s['kat'] === 'race' ? 'Balap' : 'Harian' ?></span><span class="<?= $s['stok'] > 0 ? 'ok' : 'po' ?>"><?= $s['stok'] > 0 ? 'Tersedia' : 'Pre-order' ?></span></div>
    <h3><?= e($s['nama']) ?></h3><div class="r mu"><span><?= e($s['jenis']) ?> / <?= e($s['satuan']) ?></span></div>
    <div class="hr"><span><?= rupiah($s['harga']) ?></span><?php if ($s['stok'] <= 0): ?><a class="btn sm" href="<?= base() ?>/preorder.php?id=<?= (int)$s['id_sparepart'] ?>">Pre-order</a><?php endif; ?></div></div></div><?php endforeach; ?>
  </div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Contoh pengerjaan</div><h2>Dua motor, dua tujuan.</h2></div><p>Contoh ilustratif: memulihkan motor komuter dan menyiapkan motor untuk sirkuit.</p></div>
  <div class="g2">
    <div class="card"><div class="ba"><figure><img src="<?= base() ?>/assets/img/kasus-komuter.jpg" alt="" style="width:200%;max-width:none;margin-left:0"><figcaption>Sebelum</figcaption></figure><figure style="overflow:hidden"><img src="<?= base() ?>/assets/img/kasus-komuter.jpg" alt="" style="width:200%;max-width:none;margin-left:-100%"><figcaption>Sesudah</figcaption></figure></div>
      <div class="kb"><span class="mono or">KASUS 1 · HARIAN</span><h3>Komuter 125</h3><p>Skuter harian dengan CVT bergetar dan rem depan kurang responsif.</p>
      <div class="kv"><span>Jenis motor</span><span>125 cc matik</span></div><div class="kv"><span>Kondisi awal</span><span>Belt aus / kampas tipis</span></div><div class="kv"><span>Setelah dikerjakan</span><span>Belt OEM / kampas baru / EFI bersih</span></div><div class="kv"><span>Pengujian</span><span>Road test · tarikan dan pengereman</span></div></div></div>
    <div class="card"><div class="ba"><figure style="overflow:hidden"><img src="<?= base() ?>/assets/img/kasus-underbone.jpg" alt="" style="width:200%;max-width:none"><figcaption>Sebelum</figcaption></figure><figure style="overflow:hidden"><img src="<?= base() ?>/assets/img/kasus-underbone.jpg" alt="" style="width:200%;max-width:none;margin-left:-100%"><figcaption>Sesudah</figcaption></figure></div>
      <div class="kb"><span class="mono or">KASUS 2 · BALAP</span><h3>Underbone 155</h3><p>Motor underbone khusus lintasan dengan fokus pada tenaga di putaran atas.</p>
      <div class="kv"><span>Jenis motor</span><span>155 cc underbone</span></div><div class="kv"><span>Kondisi awal</span><span>ECU standar / 14.8 HP / 13.2 Nm</span></div><div class="kv"><span>Setelah dikerjakan</span><span>Setel ulang ECU + knalpot / 18.4 HP / 15.8 Nm</span></div><div class="kv"><span>Pengujian</span><span>Uji dyno · gigi 4 · data contoh</span></div></div></div>
  </div>
</div></section>

<section class="sec alt crew"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Tim bengkel</div><h2>Mekanik di balik setelan.</h2></div><p>Kenali mekanik yang akan menangani motor Anda.</p></div>
  <div class="g2"><?php foreach ($crew as $i => $c): ?><div class="card"><?php if ($c['foto']): $src = is_file(__DIR__ . '/assets/img/' . $c['foto']) ? '/assets/img/' : '/uploads/'; ?><img src="<?= base() . $src . e($c['foto']) ?>" alt="<?= e($c['nama']) ?>"><?php endif; ?>
    <div class="b"><span class="mono or">0<?= $i + 1 ?> &nbsp;/&nbsp; <?= e($c['peran']) ?></span><h3><?= e($c['nama']) ?></h3><p><?= e($c['deskripsi']) ?></p><span class="mono"><?= e($c['keahlian']) ?></span></div></div><?php endforeach; ?></div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Alur pengerjaan</div><h2>Dari pemeriksaan sampai laporan.</h2></div><p>Tidak ada pekerjaan tambahan tanpa persetujuan Anda.</p></div>
  <div class="steps"><div><div class="n">01 <span>→</span></div><h3>Inspeksi</h3><p>Cek kondisi motor, gejala, dan target bersama mekanik.</p></div>
  <div><div class="n">02 <span>→</span></div><h3>Perkiraan biaya</h3><p>Tinjau biaya part, jasa, dan durasi sebelum menyetujui.</p></div>
  <div><div class="n">03 <span>→</span></div><h3>Kerjakan &amp; uji</h3><p>Servis atau tuning, lalu validasi lewat dyno atau road test.</p></div>
  <div><div class="n">04 <span>✓</span></div><h3>Laporan digital</h3><p>Terima catatan pekerjaan dan rekomendasi servis berikutnya.</p></div></div>
</div></section>

<section class="sec alt" id="booking"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Pesan jadwal</div><h2>Pesan jadwal servis.</h2></div><p>Pilih motor, layanan, dan waktu. Booking tersimpan di sistem dan Anda mendapat kode untuk cek status.</p></div>
  <?= flash() ?>
  <form id="bookingForm" class="bk" method="post" action="<?= base() ?>/booking_simpan.php"><?= csrf_field() ?>
    <div class="panel"><h4>Formulir booking</h4>
      <div class="f2"><div><span class="lab">Nama</span><input class="inp" name="nama" required maxlength="80"></div><div><span class="lab">No. HP / WhatsApp</span><input class="inp" name="no_hp" required pattern="[0-9+]{8,16}" maxlength="16"></div></div>
      <span class="lab">Jenis motor</span><div class="opts"><?php foreach (['Skuter matik', 'Motor bebek / sport'] as $i => $m): ?><input type="radio" name="jenis_motor" id="m<?= $i ?>" value="<?= e($m) ?>" <?= $i ? '' : 'checked' ?>><label for="m<?= $i ?>"><?= e($m) ?></label><?php endforeach; ?></div>
      <span class="lab">Layanan</span><div class="opts"><?php foreach ($layanan as $i => $l): ?><input type="radio" name="id_layanan" id="l<?= $i ?>" value="<?= (int)$l['id_layanan'] ?>" data-label="<?= e($l['nama']) ?>" <?= $i ? '' : 'checked' ?>><label for="l<?= $i ?>"><?= e($l['nama']) ?></label><?php endforeach; ?></div>
      <span class="lab">Jam kedatangan</span><div class="opts"><?php foreach (['Pagi (08:30-11:30)', 'Siang (13:00-16:00)'] as $i => $w): ?><input type="radio" name="waktu" id="w<?= $i ?>" value="<?= e($w) ?>" <?= $i ? '' : 'checked' ?>><label for="w<?= $i ?>"><?= e($w) ?></label><?php endforeach; ?></div>
      <div class="f2"><div><span class="lab">Tanggal</span><input class="inp" type="date" name="tanggal" required min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>"></div><div><span class="lab">Keluhan (opsional)</span><input class="inp" name="keluhan" maxlength="255"></div></div></div>
    <div class="panel sum"><span class="mono or">PRATINJAU BOOKING</span><h3>Ringkasan booking</h3>
      <div class="r"><span>Motor</span><span id="sMotor">-</span></div><div class="r"><span>Layanan</span><span id="sLayanan">-</span></div><div class="r"><span>Waktu</span><span id="sWaktu">-</span></div><div class="r"><span>Tanggal</span><span id="sTanggal">-</span></div>
      <button class="btn" style="width:100%;justify-content:center;margin:14px 0">Kirim booking ↗</button><span class="mu" style="font-size:12px">Jadwal belum terkonfirmasi. Tim bengkel akan membalas di WhatsApp.</span></div>
  </form>
</div></section>

<section class="sec" id="lokasi"><div class="wrap">
  <div class="sh"><div><div class="eyebrow">Lokasi bengkel</div><h2>Datang ke bengkel.</h2></div><p><?= e(BENGKEL_ALAMAT) ?></p></div>
  <div class="loc"><div class="card" style="padding:40px;display:flex;flex-direction:column;justify-content:space-between;min-height:260px"><span class="mono mu">Peta tidak ditampilkan di sini. Buka Google Maps untuk melihat rute.</span><a class="btn ghost" href="<?= e(BENGKEL_MAPS) ?>" target="_blank" rel="noopener" style="justify-content:center">Buka di Google Maps ↗</a></div>
  <div class="card info" style="padding:22px"><span class="mono or">ALAMAT BENGKEL</span><p style="font-weight:600"><?= e(BENGKEL_ALAMAT) ?></p>
    <div class="r"><span class="mu">Senin–Jumat</span><b>08:30–17:30</b></div><div class="r"><span class="mu">Sabtu</span><b>08:30–19:00</b></div><div class="r"><span class="mu">Minggu</span><b>Khusus balap</b></div>
    <div class="r"><span class="mu">WhatsApp bengkel</span><a class="or" href="https://wa.me/<?= BENGKEL_WA ?>"><b><?= e(BENGKEL_WA_TAMPIL) ?> ↗</b></a></div></div></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
