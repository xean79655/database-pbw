<?php /** @var string $judul */ $b = base(); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $b ?>/assets/css/app.css"></head><body>
<header class="top"><div class="wrap">
<a class="logo" href="<?= $b ?>/index.php"><i>///</i><?= e(APP_NAME) ?></a>
<nav><a href="<?= $b ?>/index.php#servis">Servis Harian</a><a href="<?= $b ?>/index.php#balap">Bengkel Balap</a><a href="<?= $b ?>/index.php#stok">Sparepart</a><a href="<?= $b ?>/cek.php">Cek Status</a><a href="<?= $b ?>/index.php#lokasi">Lokasi</a></nav>
<a class="btn" href="<?= $b ?>/index.php#booking">Pesan Servis <span>↗</span></a></div></header>
