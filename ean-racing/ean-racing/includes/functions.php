<?php
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n): string { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function base(): string {
    // path dasar aplikasi, supaya link benar di subfolder (htdocs/ean-racing)
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $dir = preg_replace('#/admin$#', '', $dir);
    return rtrim($dir, '/');
}
function redirect(string $url): void { header('Location: ' . $url); exit; }

// --- Flash message ---
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
    return $f ? '<div class="flash flash-' . e($f[1]) . '">' . e($f[0]) . '</div>' : '';
}

// --- CSRF ---
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Token tidak valid. Muat ulang halaman.');
    }
}

// --- Auth admin ---
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) redirect(base() . '/admin/login.php'); }

// --- Kode unik booking / pre-order ---
function kode_unik(string $prefix): string {
    return $prefix . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
}

// --- Upload foto dengan validasi ---
function upload_foto(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload gagal.');
    if ($f['size'] > UPLOAD_MAX_BYTES) throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    $nama = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $nama)) throw new RuntimeException('Gagal menyimpan foto.');
    return $nama;
}
function hapus_foto(?string $nama): void {
    if ($nama && preg_match('/^[a-z0-9\-]+\.(jpg|png|webp)$/', $nama)) @unlink(__DIR__ . '/../uploads/' . $nama);
}
