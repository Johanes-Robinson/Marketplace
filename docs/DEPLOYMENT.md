# Panduan Deploy Binusian Market

GitHub menyimpan source code, tetapi tidak menjalankan aplikasi Laravel. Hosting tetap harus menyediakan PHP, database, proses web server, dan penyimpanan persisten.

## Kebutuhan Server

- PHP 8.3 atau lebih baru dengan ekstensi `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, dan `xml`
- Composer 2
- Node.js 22 dan npm, hanya diperlukan saat build asset
- MySQL 8 atau MariaDB 10.6
- HTTPS aktif
- Document root diarahkan ke folder `public`, bukan folder utama proyek
- Akses SSH lebih disarankan agar Composer, migration, queue, dan Reverb dapat dijalankan

## 1. Siapkan Repository dan Environment

Repository yang digunakan saat ini:

```text
https://github.com/Johanes-Robinson/Marketplace.git
```

Di server, clone branch utama:

```bash
git clone https://github.com/Johanes-Robinson/Marketplace.git
cd Marketplace
cp .env.production.example .env
```

Isi `.env` dengan credential asli. Jangan upload `.env` ke GitHub. Nilai penting yang wajib disesuaikan:

```dotenv
APP_URL=https://domain-anda.com
APP_DEBUG=false
DB_HOST=...
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
MAIL_...
REVERB_...
```

Setelah nilai `APP_URL` dan domain benar:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
php artisan key:generate
npm ci
npm run build
php artisan migrate --force
php artisan db:seed --class=MasterSeeder --force
php artisan storage:link
php artisan optimize
```

`MasterSeeder` mengisi data master dosen dari CSV. Jalankan sekali pada database baru. Seeder tersebut sekarang bersifat idempotent dan tidak membuat akun testing di environment produksi.

## 2. Atur Document Root

Pada VPS dengan Nginx:

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/Marketplace/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Pada cPanel atau shared hosting, arahkan domain/subdomain ke folder `public`. Jika panel tidak mengizinkan perubahan document root, pindahkan seluruh isi `public` ke `public_html`, lalu sesuaikan path `require` di `index.php`. Cara tersebut lebih rawan kesalahan; memilih hosting yang mendukung document root Laravel lebih aman.

Jangan arahkan document root ke root repository karena `.env`, source code, database, dan file internal dapat terekspos.

## 3. Permission dan Storage

Folder berikut harus dapat ditulis oleh user PHP:

```bash
chmod -R ug+rwx storage bootstrap/cache
```

Gunakan user/grup yang sesuai dengan konfigurasi server, misalnya `www-data`. Jangan memakai permission `777`.

File gambar publik disimpan di `storage/app/public`. Upload bukti pembayaran bersifat privat di `storage/app/private`. Keduanya harus berada pada penyimpanan persisten, termasuk saat redeploy.

Jika platform hosting bersifat stateless atau filesystem-nya sementara, gunakan object storage seperti S3 dan siapkan perubahan disk pada kode sebelum production.

## 4. Queue

Verifikasi email dan pekerjaan lain menggunakan queue database. Jalankan worker di bawah process manager seperti Supervisor:

```ini
[program:binusian-worker]
command=php /var/www/Marketplace/artisan queue:work --sleep=3 --tries=3 --timeout=90
directory=/var/www/Marketplace
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/Marketplace/storage/logs/worker.log
stopwaitsecs=3600
```

Setelah setiap deploy, restart worker:

```bash
php artisan queue:restart
```

Jika hosting tidak menyediakan worker permanen dan traffic masih kecil, `QUEUE_CONNECTION=sync` dapat dipakai sebagai alternatif. Request pengiriman email akan berjalan langsung dan dapat terasa lebih lambat.

## 5. Real-time Chat

Aplikasi tetap dapat dipakai tanpa WebSocket karena halaman chat dan diskusi memiliki polling fallback.

Untuk mengaktifkan Reverb:

1. Set `BROADCAST_CONNECTION=reverb`.
2. Isi `REVERB_APP_ID`, `REVERB_APP_KEY`, dan `REVERB_APP_SECRET` dengan nilai acak yang kuat.
3. Set `REVERB_HOST` ke domain publik dan `REVERB_PORT=443`, `REVERB_SCHEME=https`.
4. Jalankan `php artisan reverb:start --host=0.0.0.0 --port=8080` melalui Supervisor.
5. Reverse proxy endpoint WebSocket `/app` dari domain HTTPS ke `127.0.0.1:8080`.
6. Jalankan `npm run build` setelah environment Reverb diisi.

Contoh blok Nginx di dalam `server` HTTPS:

```nginx
location /app {
    proxy_pass http://127.0.0.1:8080;
    proxy_http_version 1.1;
    proxy_set_header Host $host;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
}
```

Template production menggunakan fallback berikut secara default. Pertahankan konfigurasi ini jika Reverb tidak tersedia:

```dotenv
BROADCAST_CONNECTION=null
VITE_REVERB_APP_KEY=
```

Build ulang asset setelah mengubah nilai `VITE_REVERB_APP_KEY`.

## 6. Email

Gunakan SMTP penyedia email pada production. Isi `MAIL_HOST`, `MAIL_PORT`, `MAIL_SCHEME`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan `MAIL_FROM_ADDRESS`, lalu kirim email percobaan:

```bash
php artisan tinker
```

```php
Mail::raw('Tes email Binusian Market', fn ($message) => $message->to('email-anda@example.com')->subject('Tes'));
```

Pastikan queue worker aktif jika `QUEUE_CONNECTION` bukan `sync`.

## 7. Checklist Setelah Deploy

- `https://domain-anda/up` mengembalikan status `200`
- Halaman utama, login, register, dan reset password dapat dibuka
- Email verifikasi dan reset password benar-benar terkirim
- Upload foto produk, QRIS, sertifikat, dan bukti pembayaran tersimpan setelah redeploy
- Queue worker aktif
- WebSocket aktif, atau chat berstatus fallback tanpa error
- `APP_DEBUG=false`
- `.env` tidak dapat diakses lewat browser
- Backup database dan folder `storage` sudah dijadwalkan
