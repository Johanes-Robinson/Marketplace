# Binusian Market

Binusian Market adalah aplikasi marketplace berbasis Laravel untuk mahasiswa, penjual, dan dosen. Aplikasi mencakup autentikasi multi-role, verifikasi email, katalog produk, keranjang, checkout, bukti pembayaran, pelatihan dan sertifikasi seller, ruang diskusi, chat, serta notifikasi.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL 8 / MariaDB 10.6 atau SQLite untuk pengembangan
- Vite, Tailwind CSS, dan Alpine.js
- Laravel Reverb untuk real-time chat, dengan fallback polling

## Menjalankan di Lokal

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci
npm run dev
php artisan serve
```

Atur koneksi database di `.env`. Untuk pengembangan, `php artisan migrate:fresh --seed` akan mengisi master dosen dan akun development.

Untuk menjalankan seluruh layanan pengembangan, termasuk queue dan Reverb:

```bash
composer run dev
```

## Pemeriksaan Sebelum Push

```bash
php artisan test
npm run build
composer validate --no-check-publish
```

Workflow GitHub Actions akan menjalankan pemeriksaan tersebut otomatis pada setiap push dan pull request ke branch `main`.

## Deploy untuk Hosting

Panduan konfigurasi produksi, document root, queue, storage, Reverb, dan langkah deploy tersedia di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

Jangan commit file `.env`. Salin nilai yang dibutuhkan dari `.env.production.example` ke environment hosting, lalu isi credential asli langsung di server.
