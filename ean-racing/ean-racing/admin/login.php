<?php
require_once __DIR__ . '/../includes/db.php';
if (is_admin()) redirect('index.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $q = $pdo->prepare('SELECT * FROM admin WHERE username = ?'); $q->execute([trim($_POST['username'] ?? '')]);
    $a = $q->fetch();
    if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $a['id_admin']; $_SESSION['admin_nama'] = $a['nama'];
        redirect('index.php');
    }
    $err = 'Username atau password salah.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=JetBrains+Mono&family=Plus+Jakarta+Sans&display=swap" rel="stylesheet"><link rel="stylesheet" href="../assets/css/app.css"></head>
<body><form class="login panel" method="post"><?= csrf_field() ?><div class="eyebrow">Admin / <?= e(APP_NAME) ?></div><h1>Masuk.</h1>
<?php if ($err): ?><div class="flash flash-err"><?= e($err) ?></div><?php endif; ?>
<span class="lab">Username</span><input class="inp" name="username" required autofocus><span class="lab">Password</span><input class="inp" type="password" name="password" required>
<p><button class="btn" style="width:100%;justify-content:center">Masuk ↗</button></p></form></body></html>
