# Laporan Black-Box Testing Binusian Market

**Versi:** 1.0  
**Tanggal:** 19 November 2026  
**Status:** Final  
**Ruang lingkup:** Black-box testing Binusian Market  
**Lingkungan:** Laravel 13.5, PHP 8.4.24, Chrome headless 157  
**Metode:** pengujian browser end-to-end, HTTP langsung, dan regresi otomatis  
**Basis data pengujian:** SQLite sementara dengan fixture terisolasi  
**Data aplikasi utama:** tidak diubah

## 1. Ringkasan

Alur utama aplikasi dapat digunakan: autentikasi, katalog pembeli, keranjang,
checkout, unggah bukti transfer, chat, diskusi seller, pelatihan, dashboard
seller, serta dashboard dosen berhasil dibuka dan dijalankan.

Namun terdapat tiga masalah kritis yang harus diperbaiki sebelum transaksi
uang nyata: pembeli dapat menandai pembayaran selesai sendiri, stok dapat
menjadi negatif, dan toko tanpa QRIS tetap menampilkan QR sintetis yang tidak
terhubung ke rekening penjual.

Regresi otomatis menghasilkan **93 test lulus dengan 465 assertion**. Hasil
ini tidak mendeteksi tiga masalah kritis tersebut karena skenario black-box
tersebut belum tercakup.

## 2. Temuan dan prioritas

### BLK-01 - Kritis - Pembeli dapat mengonfirmasi pembayaran sendiri

**Dampak:** pesanan dapat dianggap selesai tanpa verifikasi seller. Unggahan
gambar apa pun, termasuk gambar produk, diterima sebagai bukti pembayaran.

**Langkah reproduksi:**

1. Login sebagai pembeli dan lakukan checkout.
2. Pada halaman pembayaran, unggah gambar produk yang sama sekali bukan bukti
   transfer.
3. Klik **Saya Sudah Membayar**.
4. Status langsung berubah menjadi **Pembayaran Selesai**.
5. Halaman seller langsung menampilkan pesanan sebagai pembayaran masuk.

**Hasil yang diharapkan:** status berada pada tahap menunggu verifikasi sampai
seller/admin memeriksa bukti dan menyetujuinya. Seller harus memiliki aksi
verifikasi/tolak, disertai audit trail.

### BLK-02 - Kritis - Jumlah pesanan dapat melebihi stok

**Dampak:** overselling dan stok negatif. Saat pengujian, stok produk 4, tetapi
keranjang menerima 6 unit dan checkout tetap berhasil. Setelah checkout, stok
tercatat menjadi -2.

**Langkah reproduksi:**

1. Tambahkan produk berstok 4 ke keranjang hingga jumlahnya 6.
2. Lanjutkan checkout dan isi data pengiriman.
3. Klik **Lanjut ke Pembayaran**.
4. Pesanan berhasil dibuat.

**Hasil yang diharapkan:** jumlah keranjang dibatasi oleh stok; checkout
memvalidasi ulang dan mengunci stok secara atomik; transaksi ditolak jika stok
tidak mencukupi.

### BLK-03 - Kritis - QRIS pengganti dapat menyesatkan pembayaran

**Dampak:** toko tanpa QRIS tetap menampilkan gambar QR yang dibuat oleh API
pihak ketiga dari data sintetis, misalnya `QRIS-<order>-<seller>`. Gambar
tersebut tampil sebagai **QRIS Pembayaran**, tetapi tidak dapat membayar seller.

**Langkah reproduksi:**

1. Gunakan toko yang belum mengunggah QRIS.
2. Checkout produk dari toko tersebut.
3. Buka halaman pembayaran.
4. Aplikasi menampilkan QR dari layanan eksternal dan tidak memberi peringatan
   bahwa QRIS toko belum tersedia.

**Hasil yang diharapkan:** transaksi diblokir atau diberi status jelas
“QRIS belum tersedia”. Hanya QRIS yang diunggah dan dimiliki seller yang boleh
ditampilkan.

### BLK-04 - Tinggi - Login tidak memiliki pembatasan percobaan

**Dampak:** mempermudah brute force dan credential stuffing.

**Bukti:** delapan percobaan login dengan password salah tetap diproses normal;
tidak ada respons `429 Too Many Requests` atau jeda.

**Hasil yang diharapkan:** rate limit per akun/IP, backoff, dan pencatatan
percobaan login gagal.

### BLK-05 - Menengah - Kategori produk seller tidak cocok dengan filter pembeli

**Dampak:** produk berhasil dibuat dan terlihat pada daftar semua produk, tetapi
tidak muncul pada filter kategori yang sesuai.

**Contoh yang direproduksi:** seller memilih **Film, Animasi, Video**; produk
muncul di semua produk, tetapi filter **Film & Video** menampilkan 0 produk.

Kategori lain yang berpotensi terdampak:

- Desain Komunikasi Visual vs DKV
- Jasa dan Perdagangan vs Jasa & Dagang
- Penelitian dan Pengembangan/Pendidikan vs Pendidikan
- Televisi dan Radio vs TV & Radio

**Hasil yang diharapkan:** seller dan pembeli memakai satu sumber kategori yang
sama dan konsisten.

### BLK-06 - Menengah - Validasi form gagal tanpa pesan yang terlihat

**Registrasi:** nomor telepon `123` ditolak, tetapi halaman kembali tanpa pesan
error pada field telepon.

**Checkout:** mengirim form tanpa nama, WhatsApp, dan alamat tidak menampilkan
pesan validasi pada halaman.

**Hasil yang diharapkan:** setiap field yang gagal menampilkan pesan spesifik,
field ditandai, dan fokus diarahkan ke bagian yang perlu diperbaiki.

### BLK-07 - Rendah - Ringkasan keranjang menampilkan jumlah baris, bukan kuantitas

Untuk satu produk dengan kuantitas 6 dan total Rp 750.000, ringkasan
menampilkan **1 barang**. Nilai ini membingungkan karena jumlah unit adalah 6.

### BLK-08 - Rendah - Identitas penjual tidak konsisten pada pembayaran

Bagian QRIS menampilkan nama toko, sedangkan detail tagihan menampilkan nama
akun seller. Pengguna dapat mengira keduanya adalah pihak atau toko yang
berbeda.

### Gap requirement - Katalog belum dapat diakses publik

Permintaan ke `/customer/products` tanpa login dialihkan ke `/login`.
Dokumen requirement `SYS-05` menetapkan katalog dan detail produk dapat dilihat
pengunjung tanpa login.

## 3. Hasil yang lulus

- Halaman publik dasar merespons `200`; halaman tidak dikenal merespons `404`.
- Login valid mengarahkan customer, seller, dan dosen ke area masing-masing.
- Login salah menampilkan pesan gagal.
- Customer dapat mencari produk, membuka detail, menambah/mengubah menghapus
  item keranjang, checkout, dan mengunggah bukti transfer.
- Customer lain mendapat `404` saat membuka status pesanan milik pengguna lain.
- Seller dapat membuka dashboard, pelatihan, produk, pembayaran, chat, dan
  membuat ruang diskusi.
- Chat pembeli-seller dapat mengirim pesan dan muncul di inbox seller.
- Dosen dapat membuka dashboard, detail pelatihan, mengubah modul, melihat
  peserta, dan absensi.
- Akses lintas role diarahkan kembali ke dashboard sesuai role.
- Tidak ditemukan horizontal overflow pada halaman utama yang diuji dengan
  emulasi perangkat seluler.
- Seluruh 93 test regresi lulus saat aset produksi digunakan.

## 4. Rekomendasi urutan perbaikan

1. Pisahkan status `pending payment`, `waiting verification`, `paid`, dan
   `rejected`; tambahkan aksi verifikasi seller/admin.
2. Wajibkan QRIS seller sebelum produk dapat di-checkout dan hapus QR sintetis.
3. Tambahkan validasi serta penguncian stok atomik pada keranjang dan checkout.
4. Satukan daftar kategori seller dan filter pembeli.
5. Tambahkan rate limit login, validasi form yang terlihat, dan test E2E untuk
   seluruh alur transaksi di atas.

## 5. Catatan eksekusi

Pengujian memakai database SQLite sementara. Database MySQL aplikasi utama dan
akun pengguna yang sudah ada tidak diubah. Kegagalan awal pada satu test aset
merupakan efek `public/hot` yang menunjuk ke Vite development; setelah aset
produksi digunakan, seluruh suite lulus.
