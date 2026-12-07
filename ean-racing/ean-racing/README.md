# EAN Racing – Sistem Katalog & Booking Servis Motor (PHP Native + PDO + MySQL)

## Cara menjalankan (XAMPP / Laragon)
1. Salin folder `ean-racing` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka phpMyAdmin → Import `database/ean_racing.sql` (otomatis membuat database `ean_racing`).
3. Cek `config.php` bila user/password MySQL berbeda.
4. Buka `http://localhost/ean-racing/`.
5. Admin: `http://localhost/ean-racing/admin/login.php` → user `admin`, password `admin123` (ganti setelah demo).

## Struktur
- `config.php` – konfigurasi DB & identitas bengkel (nama, WhatsApp, alamat)
- `includes/` – koneksi PDO, fungsi bantu (CSRF, upload, flash), header/footer
- `index.php` – landing page sesuai desain Figma, data dari database
- `booking_simpan.php`, `preorder.php`, `cek.php` – alur pelanggan
- `admin/` – login + CRUD layanan, sparepart, mekanik; kelola booking & pre-order
- `database/ean_racing.sql` – struktur 8 tabel (PK/FK, 3NF) + data contoh
- `assets/` CSS/JS/foto desain, `uploads/` foto sparepart & mekanik

## Keamanan dasar
Prepared statement PDO, `password_hash`/`password_verify`, token CSRF, escape output `htmlspecialchars`, validasi upload (MIME & ukuran), transaksi pada penyimpanan booking/pre-order.
