# Requirement Dasar dan Benchmark Aplikasi Serupa

**Versi:** 1.0  
**Tanggal:** 17 November 2026  
**Status:** Draft untuk validasi  
**Sistem yang dianalisis:** Binusian Market  
**Ruang lingkup:** Produk fisik UMKM binaan BINUS, pembeli umum, pelatihan seller, dan pembayaran QRIS manual untuk pilot  
**Dokumen pendamping:** Requirement Berdasarkan Kebutuhan Pengguna

## 1. Tujuan dokumen

Dokumen ini menetapkan requirement dasar Binusian Market berdasarkan:

1. Alur bisnis marketplace dan pelatihan yang dibutuhkan sistem.
2. Praktik umum pada Tokopedia, Shopee, Lazada, dan TikTok Shop.
3. Pola LMS BINUSMAYA untuk komponen pelatihan.
4. Gap antara kemampuan aplikasi saat ini dan kemampuan minimum sebelum pilot.

Requirement yang berasal langsung dari jawaban survei UMKM tidak dimasukkan ke dokumen ini. Requirement tersebut dipisahkan pada dokumen **Requirement Berdasarkan Kebutuhan Pengguna** agar sumber, metode, dan prioritasnya dapat ditelusuri tersendiri.

## 2. Batasan dan asumsi

- Binusian Market adalah marketplace terkurasi untuk UMKM binaan BINUS.
- Seller harus menyelesaikan pelatihan sebelum dapat membuka toko.
- Satu seller memiliki satu toko pada versi awal.
- Satu checkout dapat berisi produk dari beberapa seller.
- Produk yang dijual pada MVP adalah produk fisik.
- Kategori jasa dapat ditampilkan sebagai informasi, tetapi belum masuk alur checkout.
- Pembayaran QRIS manual diperbolehkan selama pilot dengan verifikasi seller/admin.
- BINUSMAYA adalah acuan LMS kampus, bukan pesaing langsung marketplace.
- Perbandingan aplikasi lain berfokus pada pengalaman pengguna yang umum terlihat, bukan audit sistem internal.

## 3. Aktor sistem

| Aktor | Tanggung jawab utama |
|---|---|
| Pembeli | Mencari produk, checkout, membayar, memantau pesanan, mengajukan masalah, dan memberi ulasan. |
| Seller | Mengikuti pelatihan, membuka toko, mengelola produk, memproses pesanan, dan memantau performa. |
| Dosen/fasilitator | Membuat materi dan sesi pelatihan, mengelola peserta, menilai, serta menerbitkan sertifikasi. |
| Admin platform | Memverifikasi seller, mengawasi katalog, menangani pembayaran, refund, sengketa, dan laporan. |
| Manajemen program | Melihat laporan agregat pelatihan, penjualan, dan dampak program UMKM. |
| Sistem pembayaran/pengiriman | Menyediakan callback pembayaran atau data resi jika integrasi digunakan. |

## 4. Skala prioritas

- **P0:** wajib sebelum pilot yang memproses uang nyata.
- **P1:** wajib untuk public beta.
- **P2:** pengembangan setelah alur inti stabil.

## 5. Requirement fungsional dasar

| ID | Kebutuhan | Aktor utama | Hasil yang diharapkan | Prioritas |
|---|---|---|---|---|
| SYS-01 | Registrasi dan autentikasi | Semua | Pengguna dapat mendaftar, verifikasi email, login, logout, dan reset password. | P0 |
| SYS-02 | Manajemen peran dan hak akses | Semua | Customer, seller, dosen, admin, dan manajemen hanya mengakses data sesuai perannya. | P0 |
| SYS-03 | Verifikasi pengguna dan seller | Admin | Admin dapat menyetujui, menolak, atau menonaktifkan akun seller dengan alasan. | P0 |
| SYS-04 | Profil dan alamat | Pembeli, seller | Pengguna dapat mengubah profil dan menyimpan beberapa alamat pengiriman. | P0 |
| SYS-05 | Katalog publik | Pengunjung | Katalog, detail produk, dan halaman toko dapat dilihat tanpa login. | P0 |
| SYS-06 | Pencarian, filter, dan urutan | Pengunjung | Pengguna dapat mencari produk/toko serta memfilter kategori, harga, lokasi, dan ketersediaan. | P0 |
| SYS-07 | Detail produk | Pembeli | Produk menampilkan gambar, harga, stok, deskripsi, toko, kebijakan, status seller, dan ulasan. | P0 |
| SYS-08 | Halaman toko | Pengunjung | Toko menampilkan profil, status verifikasi, produk aktif, reputasi, dan kebijakan. | P0 |
| SYS-09 | Pengelolaan toko dan produk | Seller | Seller dapat membuat, mengubah, menerbitkan, menonaktifkan, dan mengarsipkan produk. | P0 |
| SYS-10 | Pengelolaan stok dan varian | Seller | Stok dapat diperbarui; varian memiliki SKU dan stok sendiri. | P0 untuk stok, P1 untuk varian |
| SYS-11 | Keranjang | Pembeli | Pembeli dapat menambah, mengubah jumlah, dan menghapus produk dari beberapa toko. | P0 |
| SYS-12 | Validasi stok saat checkout | Sistem | Harga dan stok divalidasi ulang; stok dikunci secara atomik untuk mencegah overselling. | P0 |
| SYS-13 | Checkout multi-seller | Pembeli | Checkout membuat parent order dan suborder per seller tanpa perbedaan total. | P0 |
| SYS-14 | Snapshot alamat dan item | Sistem | Nama, telepon, alamat, kebijakan, harga, dan item disimpan sebagai snapshot order. | P0 |
| SYS-15 | Pembayaran | Pembeli | Sistem menampilkan metode, nominal, batas waktu, dan status pembayaran. | P0 |
| SYS-16 | Verifikasi dan rekonsiliasi pembayaran | Seller, admin | Bukti bayar diverifikasi atau ditolak; semua perubahan dicatat dalam ledger. | P0 |
| SYS-17 | Siklus dan riwayat pesanan | Pembeli, seller | Status pesanan dapat dilacak dari pembayaran sampai selesai atau dibatalkan. | P0 |
| SYS-18 | Pemenuhan pesanan | Seller | Seller dapat memproses, menyiapkan, mengirim, dan mengisi nomor resi atau bukti serah. | P0 |
| SYS-19 | Pembatalan, refund, dan sengketa | Pembeli, seller, admin | Pengguna dapat mengajukan kasus dengan alasan dan bukti; admin dapat memutuskan penyelesaian. | P0 |
| SYS-20 | Rating dan ulasan | Pembeli | Pembeli dengan order selesai dapat menilai produk dan toko; konten dapat dimoderasi. | P0 |
| SYS-21 | Chat dan pelaporan | Pembeli, seller, dosen | Pengguna dapat berkomunikasi sesuai relasi; pesan dapat dilaporkan dan dimoderasi. | P0 untuk chat, P1 untuk moderasi |
| SYS-22 | Komunitas seller | Seller | Seller dapat membuat atau mengikuti ruang diskusi UMKM dengan kontrol anggota. | P1 |
| SYS-23 | Dashboard seller | Seller | Seller melihat produk, pesanan, pembayaran, target, dan metrik penjualan. | P0 |
| SYS-24 | Pengelolaan pelatihan | Dosen | Dosen dapat mengelola program, modul, materi, sesi, peserta, evaluasi, dan sertifikat. | P0 |
| SYS-25 | Progres dan sertifikasi seller | Dosen, seller | Sistem menghitung progres, menilai kelulusan, dan mengaktifkan status Certified. | P0 |
| SYS-26 | Kontrol akses berdasarkan sertifikasi | Sistem | Seller yang belum memenuhi syarat tidak dapat membuka toko atau menerbitkan produk. | P0 |
| SYS-27 | Notifikasi | Semua | Pengguna menerima notifikasi akun, pelatihan, pembayaran, pesanan, dan sengketa. | P0 |
| SYS-28 | Console admin | Admin | Admin dapat mengelola seller, katalog, pembayaran, refund, sengketa, ulasan, dan laporan. | P0 |
| SYS-29 | Audit trail | Sistem/admin | Aktivitas kritis menyimpan aktor, waktu, alasan, dan perubahan nilai. | P0 |
| SYS-30 | Laporan dan analitik | Admin, manajemen | Sistem menyediakan laporan penjualan, onboarding, pelatihan, dan dampak program. | P1 |

## 6. Requirement nonfungsional dasar

| ID | Kebutuhan | Kriteria minimum | Prioritas |
|---|---|---|---|
| NFR-01 | Keamanan | Kontrol OWASP, CSRF, rate limit, hashing password, dan otorisasi per resource. | P0 |
| NFR-02 | Perlindungan file | Bukti pembayaran dan sertifikat hanya dapat diakses pihak terkait. | P0 |
| NFR-03 | Privasi | Menerapkan data minimization, consent, retensi, dan hak pengguna sesuai UU PDP. | P0 |
| NFR-04 | Performa | P95 halaman katalog di bawah 2,5 detik dan pencarian di bawah 1 detik pada dataset pilot. | P0 |
| NFR-05 | Reliabilitas | Checkout dan verifikasi pembayaran atomik serta idempoten. | P0 |
| NFR-06 | Aksesibilitas | Target WCAG 2.1 AA untuk form, kontras, keyboard, dan pesan kesalahan. | P1 |
| NFR-07 | Perangkat | Tampilan mobile-first pada lebar 360 px ke atas. | P0 |
| NFR-08 | Backup | Backup harian, RPO 24 jam, dan RTO 4 jam untuk pilot. | P0 |
| NFR-09 | Observability | Log terstruktur, metrik checkout, alert error, dan audit aktivitas admin. | P0 |
| NFR-10 | Kualitas | Requirement P0 memiliki integration atau end-to-end test. | P0 |

## 7. Benchmark marketplace serupa

Pembanding: Tokopedia, Shopee, Lazada, dan TikTok Shop. Penilaian berfokus pada kapabilitas pengalaman pengguna yang umum terlihat.

Keterangan: **Ada** = tersedia, **Sebagian** = tersedia dalam bentuk terbatas, **Belum** = belum tersedia pada Binusian Market.

| Kapabilitas | Binusian Market saat ini | Tokopedia | Shopee | Lazada | TikTok Shop | Requirement dasar |
|---|---|---|---|---|---|---|
| Katalog tanpa login | Belum | Ada | Ada | Ada | Ada | Wajib P0 untuk akuisisi pembeli. |
| Pencarian produk dan toko | Sebagian, nama produk | Ada | Ada | Ada | Ada | Tambahkan pencarian toko, kategori, dan filter. |
| Halaman toko | Belum | Ada | Ada | Ada | Ada | Wajib untuk reputasi dan kepercayaan. |
| Keranjang | Ada | Ada | Ada | Ada | Ada | Pertahankan dan validasi stok. |
| Checkout multi-seller | Sebagian | Ada | Ada | Ada | Ada | Pisahkan parent order dan suborder seller. |
| Pembayaran | Sebagian, bukti langsung dianggap selesai | Ada | Ada | Ada | Ada | Tambahkan status menunggu verifikasi dan ledger. |
| Riwayat dan pelacakan | Belum | Ada | Ada | Ada | Ada | Wajib sebelum menerima uang nyata. |
| Pembatalan dan refund | Belum | Ada | Ada | Ada | Ada | Wajib memiliki alur dan audit. |
| Rating dan ulasan | Belum | Ada | Ada | Ada | Ada | Wajib setelah transaksi selesai. |
| Chat pembeli-seller | Ada | Ada | Ada | Ada | Ada | Tambahkan konteks produk/order dan pelaporan. |
| Analytics seller | Sebagian | Ada | Ada | Ada | Ada | Lengkapi metrik produk dan penjualan. |
| Pelatihan seller | **Ada, pembeda** | Tidak utama | Sebagian | Sebagian | Sebagian | Dipertahankan dan diperkuat. |
| Komunitas UMKM | **Ada, pembeda** | Tidak utama | Sebagian | Sebagian | Sebagian | Dipertahankan sebagai layanan pendamping. |

### 7.1 Insight benchmark marketplace

1. Marketplace yang matang memiliki siklus transaksi tertutup, bukan hanya katalog dan tombol bayar.
2. Kepercayaan dibangun melalui verifikasi, riwayat transaksi, ulasan, perlindungan pembeli, dan mekanisme sengketa.
3. Marketplace besar memisahkan fitur fondasi dari fitur pertumbuhan seperti iklan, loyalty, dan live commerce.
4. Pembeda Binusian Market berada pada onboarding, pelatihan, kurasi, dan komunitas seller.

## 8. Benchmark pelatihan dengan BINUSMAYA

BINUSMAYA adalah LMS dan portal akademik institusi. Pada bagian LMS, antarmuka publik menunjukkan pola course/period/class, jadwal kelas, attendance, forum, assignment, assessment, virtual class, article, video, link, SCORM, announcement, grade, dan daftar aktivitas/todo.

Fitur tersebut menjadi acuan untuk melengkapi modul pelatihan, tetapi Binusian Market tidak perlu membuat LMS kampus lengkap. Modul pelatihan hanya perlu mendukung perjalanan seller dari mempelajari materi sampai dinyatakan siap berjualan.

### 8.1 Perbandingan kapabilitas pembelajaran

| Kapabilitas | Binusian Market saat ini | BINUSMAYA | Requirement dasar |
|---|---|---|---|
| Struktur program dan kelas | Sebagian: daftar pelatihan datar | Course, period, dan class | Gunakan hierarki program -> modul -> sesi. |
| Materi pembelajaran | Sebagian: hanya deskripsi teks | Article, video, link, SCORM, LTI | Tambahkan materi teks, PDF, gambar, video, dan URL. |
| Jadwal pertemuan | Sebagian: satu tanggal dan lokasi | Ongoing/upcoming class session | Satu modul dapat memiliki beberapa sesi. |
| Pendaftaran peserta | Ada | Course/class membership | Tambahkan kapasitas, syarat, dan batas waktu daftar. |
| Absensi | Ada, manual oleh dosen | Attendance pada class/course | Pertahankan dan hubungkan dengan sesi. |
| Forum dan pengumuman | Sebagian | Forum dan announcement | Tambahkan diskusi per modul dan pengumuman kelas. |
| Tugas dan evaluasi | Belum | Assignment dan assessment | Tambahkan tugas, kuis, nilai, dan batas lulus. |
| Progres belajar | Sebagian: berdasarkan kehadiran | Progress, grade, dan todo | Hitung dari materi, kehadiran, dan evaluasi. |
| Kelas virtual | Belum, hanya chat | Virtual class/video conference | Integrasikan tautan video conference. |
| Kalender dan deadline | Belum | Class schedule dan todo | Tampilkan jadwal dan batas tugas pada dashboard. |
| Sertifikat | Ada, PDF yang diunggah dosen | Perlu konfirmasi | Pertahankan karena dibutuhkan untuk akses toko. |
| Laporan peserta | Sebagian | Grade dan attendance | Tambahkan laporan per program, modul, dan peserta. |
| Akses toko setelah lulus | **Ada, pembeda** | Tidak dirancang untuk marketplace | Pertahankan sebagai aturan bisnis utama. |
| Dampak penjualan peserta | Belum | Tidak relevan | Hubungkan kelulusan dengan toko dan omzet. |

### 8.2 Requirement pelatihan dasar

| ID | Requirement pelatihan | Acceptance criteria | Prioritas |
|---|---|---|---|
| TRN-01 | Program pelatihan memiliki daftar modul dan urutan yang jelas. | Seller melihat progres per modul dan total program. | P0 |
| TRN-02 | Setiap modul memiliki tujuan, deskripsi, durasi, materi, dan prasyarat. | Modul tidak dapat diselesaikan sebelum prasyarat terpenuhi. | P0 |
| TRN-03 | Dosen dapat mengunggah atau menautkan materi teks, PDF, gambar, video, dan URL. | File privat terotorisasi; tautan eksternal diberi peringatan. | P0 |
| TRN-04 | Satu modul dapat memiliki beberapa sesi pertemuan. | Jadwal, lokasi/tautan, fasilitator, dan status setiap sesi tercatat. | P0 |
| TRN-05 | Seller dapat mendaftar selama pendaftaran dan kapasitas tersedia. | Tidak ada pendaftaran ganda; kapasitas dan waktu divalidasi. | P0 |
| TRN-06 | Dosen mencatat kehadiran per sesi. | Absensi terkunci setelah sesi ditutup; koreksi admin diaudit. | P0 |
| TRN-07 | Modul memiliki kuis, tugas, atau checklist bisnis dengan batas lulus. | Nilai dan jawaban tersimpan; percobaan ulang mengikuti aturan dosen. | P0 |
| TRN-08 | Progres modul dihitung dari komponen yang diselesaikan. | Komponen yang belum dinilai menghasilkan status pending. | P0 |
| TRN-09 | Progres program tampil pada dashboard seller dan dosen. | Persentase, modul selesai, tugas tertunda, dan langkah berikutnya terlihat. | P0 |
| TRN-10 | Dosen melihat peserta, kehadiran, nilai, dan kelulusan. | Data dapat difilter dan dibatasi pada kelas dosen. | P0 |
| TRN-11 | Tersedia diskusi per modul dan pengumuman kelas. | Dosen dapat mengumumkan perubahan; peserta dapat bertanya. | P1 |
| TRN-12 | Seller menerima notifikasi jadwal, materi, batas tugas, dan hasil evaluasi. | Notifikasi menaut ke halaman yang tepat dan tidak menggandakan aksi. | P0 |
| TRN-13 | Modul mendukung tautan kelas virtual. | Tautan hanya terlihat peserta terdaftar. | P1 |
| TRN-14 | Sistem menerbitkan sertifikat setelah seluruh syarat terpenuhi. | Sertifikat memiliki ID unik, peserta, program, tanggal, dan verifikasi. | P0 |
| TRN-15 | Status Certified hanya aktif setelah kelulusan disetujui. | Perubahan status memiliki audit; pencabutan menonaktifkan akses jual. | P0 |
| TRN-16 | Manajemen melihat laporan pelatihan dan outcome penjualan. | Laporan menghubungkan kelulusan dengan toko, transaksi, dan omzet. | P1 |
| TRN-17 | Materi dan aturan penilaian memiliki versi. | Kelulusan lama menyimpan versi program yang berlaku. | P1 |
| TRN-18 | Data peserta dapat disinkronkan dengan BINUSMAYA jika diperlukan. | Integrasi hanya dibuat setelah API/SSO resmi disepakati. | P2 |

### 8.3 Keputusan arsitektur pelatihan

| Pilihan | Kelebihan | Keterbatasan | Rekomendasi |
|---|---|---|---|
| Modul pelatihan ringan di Binusian Market | Menyatu dengan onboarding seller dan kontrol toko. | Harus membangun materi, evaluasi, dan laporan. | **Utama untuk pilot UMKM.** |
| Integrasi langsung dengan BINUSMAYA | Memanfaatkan LMS, kelas, materi, nilai, dan akun kampus. | Bergantung pada SSO/API resmi dan tidak semua seller memiliki akun kampus. | Jika seluruh peserta menggunakan akun institusi. |
| Hybrid | Kelas berjalan di BINUSMAYA dan kelulusan disinkronkan. | Integrasi dan konsistensi data lebih kompleks. | Setelah pilot atau jika program resmi memang berada di BINUSMAYA. |

## 9. Aturan sertifikasi dasar

Aturan pilot yang disarankan:

```text
Seluruh modul wajib selesai
+ minimum kehadiran terpenuhi
+ evaluasi/tugas mencapai nilai minimum
+ dosen menyetujui kelulusan
= Certified Seller
```

Status Certified menjadi syarat untuk membuka toko dan menerbitkan produk. Perubahan status harus memiliki audit dan alasan.

## 10. Gap aplikasi saat ini

| Area | Kondisi saat ini | Gap utama |
|---|---|---|
| Transaksi | Keranjang dan checkout tersedia. | Belum ada siklus order lengkap, alamat snapshot, pembatalan, refund, dan pemenuhan. |
| Pembayaran | Bukti bayar diunggah. | Bukti langsung mengubah status menjadi selesai; belum ada review dan ledger. |
| Stok | Stok dikurangi saat checkout. | Belum ada validasi/reservasi stok yang mencegah overselling. |
| Katalog | Pencarian nama dan kategori sederhana. | Belum ada katalog publik, filter, halaman toko, dan variasi produk. |
| Kepercayaan | Ada label Certified. | Belum ada ulasan, sengketa, perlindungan pembeli, dan moderasi. |
| Admin | Belum tersedia. | Tidak ada operator untuk verifikasi, refund, sengketa, dan pengawasan. |
| Pelatihan | Sesi, absensi, progres 10 modul, dan sertifikat dasar. | Belum ada materi terstruktur, evaluasi, nilai, hierarki program, kalender, dan laporan. |
| Sertifikasi | Berdasarkan kehadiran dan sesi ditutup. | Belum membuktikan pemahaman materi atau kesiapan operasional seller. |
| Komunitas | Chat dan diskusi seller tersedia. | Moderasi dan pelaporan belum lengkap. |

## 11. Prioritas implementasi

### Tahap 0 - Fondasi transaksi dan pelatihan

- Admin, verifikasi seller, dan audit trail.
- Parent order, suborder, snapshot alamat, stok atomik, dan pemenuhan.
- Pembayaran menunggu verifikasi dan ledger.
- Riwayat pesanan, pembatalan, refund, sengketa dasar, dan ulasan.
- Program pelatihan, modul, materi, evaluasi, progres, dan sertifikat.

### Tahap 1 - Public beta

- Filter lanjutan, halaman toko, varian, voucher, dan analytics seller.
- Forum, pengumuman, kalender, dan kelas virtual.
- Laporan pelatihan dan dampak penjualan.
- Moderasi konten dan preferensi notifikasi.

### Tahap 2 - Integrasi dan pertumbuhan

- SSO atau sinkronisasi BINUSMAYA.
- Rekomendasi produk, loyalty, dan social commerce.
- Otomasi payout dan integrasi pembayaran/pengiriman lanjutan.

## 12. Kesimpulan

1. Requirement dasar harus menutup transaksi, kepercayaan, onboarding, dan pelatihan seller secara utuh.
2. Marketplace serupa menunjukkan bahwa katalog, pembayaran, riwayat, after-sales, dan reputasi adalah satu pengalaman.
3. BINUSMAYA menjadi acuan untuk course/class, materi, absensi, evaluasi, nilai, progres, komunikasi, dan pelaporan.
4. Binusian Market tidak perlu menyalin seluruh LMS kampus. Fokusnya adalah pelatihan ringan yang terhubung ke izin berjualan.
5. Requirement tambahan berdasarkan pengguna harus dibaca pada dokumen pendamping agar sumber dan prioritasnya tidak tercampur dengan benchmark.

## 13. Referensi

- [BINUSMAYA](https://binusmaya.binus.ac.id/)
- [Tokopedia](https://www.tokopedia.com/)
- [Shopee Indonesia](https://shopee.co.id/)
- [Lazada Indonesia](https://www.lazada.co.id/)
- [TikTok Shop Seller Center Indonesia](https://seller-id.tiktok.com/)
- [UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi](https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022)
- [WCAG 2.1](https://www.w3.org/TR/WCAG21/)
