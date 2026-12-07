# Analisis Kebutuhan Sistem Binusian Market

**Versi:** 0.3  
**Tanggal:** 17 November 2026  
**Status:** Draft analisis kebutuhan  
**Sistem yang dianalisis:** Binusian Market  
**Ruang lingkup awal:** Produk fisik UMKM binaan BINUS, pembeli umum, pelatihan seller, dan pembayaran QRIS manual untuk pilot

## 1. Tujuan analisis

Dokumen ini disusun untuk:

1. Menetapkan daftar kebutuhan sistem sebelum merancang basis data, API, dan antarmuka.
2. Memisahkan kebutuhan marketplace dari kebutuhan modul pelatihan.
3. Membandingkan kebutuhan marketplace dengan aplikasi marketplace serupa.
4. Membandingkan kebutuhan pelatihan dengan BINUSMAYA sebagai acuan LMS kampus.
5. Menentukan prioritas requirement untuk pilot dan pengembangan berikutnya.
6. Memasukkan kebutuhan nyata UMKM dari hasil survei ke dalam daftar requirement yang dapat dilacak.

Analisis tidak menganggap BINUSMAYA sebagai pesaing marketplace. BINUSMAYA digunakan sebagai pembanding untuk komponen pembelajaran, sedangkan Tokopedia, Shopee, Lazada, dan TikTok Shop digunakan sebagai pembanding komponen perdagangan.

## 2. Batasan dan asumsi

- Binusian Market adalah marketplace terkurasi untuk UMKM binaan BINUS.
- Seller harus menyelesaikan pelatihan sebelum dapat membuka toko.
- Satu seller memiliki satu toko pada versi awal.
- Satu checkout dapat berisi produk dari beberapa seller.
- Produk yang dijual pada MVP adalah produk fisik.
- Kategori jasa dapat ditampilkan sebagai informasi, tetapi belum masuk alur checkout.
- Pembayaran QRIS manual diperbolehkan selama pilot, dengan verifikasi seller/admin.
- BINUSMAYA dianalisis sebagai acuan fitur LMS, bukan sebagai sistem yang harus ditiru seluruhnya.
- Perbandingan BINUSMAYA menggunakan informasi dari halaman publik, modul LMS yang terlihat pada antarmuka publik, dan pola umum LMS kampus. Fitur rinci di dalam akun berhak akses perlu dikonfirmasi kepada pemilik sistem.

## 3. Aktor sistem

| Aktor | Tanggung jawab utama |
|---|---|
| Pembeli | Mencari produk, checkout, membayar, memantau pesanan, mengajukan masalah, dan memberi ulasan. |
| Seller | Mengikuti pelatihan, membuka toko, mengelola produk, memproses pesanan, dan memantau performa. |
| Dosen/fasilitator | Membuat materi dan sesi pelatihan, mengelola peserta, menilai, serta menerbitkan sertifikasi. |
| Admin platform | Memverifikasi seller, mengawasi katalog, menangani pembayaran, refund, sengketa, dan laporan. |
| Manajemen program | Melihat laporan agregat pelatihan, penjualan, dan dampak program UMKM. |
| Sistem pembayaran/pengiriman | Menyediakan callback pembayaran atau data resi jika integrasi digunakan. |

## 4. Daftar requirement sistem

Prioritas:

- **P0:** wajib sebelum pilot dengan transaksi nyata.
- **P1:** wajib untuk public beta.
- **P2:** pengembangan setelah alur inti stabil.

### 4.1 Dasar requirement dari data survei

Analisis ini menggunakan 30 respons survei UMKM yang diterima pada Agustus-Oktober 2026. Data diolah secara deskriptif dan agregat; nama usaha serta identitas responden tidak ditampilkan. Pertanyaan pilihan ganda dapat memiliki lebih dari satu jawaban, sehingga persentasenya tidak harus berjumlah 100%.

#### Profil responden

| Profil | Kategori | Jumlah | Persentase |
|---|---|---:|---:|
| Bidang usaha | Fashion / pakaian | 14 | 46,7% |
| Bidang usaha | Kuliner / makanan dan minuman | 10 | 33,3% |
| Bidang usaha | Jasa | 3 | 10,0% |
| Bidang usaha | Kerajinan / kriya | 2 | 6,7% |
| Bidang usaha | Lainnya | 1 | 3,3% |
| Pendidikan | SMA/SMK/sederajat | 15 | 50,0% |
| Pendidikan | Diploma D3 | 9 | 30,0% |
| Pendidikan | S1/S2/S3 | 6 | 20,0% |
| Pemanfaatan digital | Sudah berjualan online | 28 | 93,3% |
| Pemanfaatan digital | Belum berjualan online | 2 | 6,7% |
| Pengalaman pelatihan | Pernah mengikuti | 15 | 50,0% |
| Pengalaman pelatihan | Belum pernah mengikuti | 15 | 50,0% |

#### Kendala dan kebutuhan fitur

| Kendala usaha | Jumlah | Persentase | Implikasi requirement |
|---|---:|---:|---|
| Keterbatasan modal usaha | 17 | 56,7% | Sediakan literasi keuangan dan informasi program pembiayaan; jangan membangun fitur pinjaman pada MVP. |
| Kurangnya pemahaman pemasaran digital | 14 | 46,7% | Sediakan jalur pembelajaran pemasaran digital yang langsung dipraktikkan di toko. |
| Kurangnya keterampilan manajemen keuangan/operasional | 13 | 43,3% | Tambahkan materi, checklist, dan target operasional sederhana. |
| Sulit melakukan inovasi/variasi produk | 12 | 40,0% | Tambahkan materi inovasi produk dan panduan pengelolaan katalog. |

| Fitur yang dipilih responden | Jumlah | Persentase | Prioritas awal |
|---|---:|---:|---|
| Ruang diskusi antar-pelaku UMKM | 23 | 76,7% | P0 |
| Pendampingan live chat dengan mentor | 16 | 53,3% | P0 |
| Pengingat target harian | 14 | 46,7% | P0 |
| Modul video | 9 | 30,0% | P0 sebagai salah satu format materi |
| Sertifikat digital siap dipajang | 7 | 23,3% | P0 |

#### Persepsi responden

Skala 1-5: 1 menunjukkan penilaian paling rendah dan 5 paling tinggi.

| Pertanyaan | Rata-rata | Distribusi jawaban | Interpretasi |
|---|---:|---|---|
| Kesulitan beradaptasi dengan platform belajar dan berjualan yang terpisah | 3,63 | 16 dari 30 memilih 4-5 | Pemisahan sistem dirasakan cukup menyulitkan; integrasi layanan relevan. |
| Ketertarikan pada marketplace dengan pelatihan terintegrasi | 4,03 | 22 dari 30 memilih 4-5 | Minat tinggi, meskipun dua responden memberi nilai 1. |
| Keyakinan bahwa pelatihan aplikatif meningkatkan pendapatan | 3,93 | 17 dari 30 memilih 4-5 | Pelatihan praktik diyakini membantu, tetapi tetap perlu diukur terhadap hasil nyata. |

Dari 15 responden yang pernah mengikuti pelatihan, 11 menerima materi yang lebih banyak teori dan 12 menyatakan sulit menjaga konsistensi karena tidak ada wadah praktik langsung. Temuan ini menjadi dasar utama untuk mengubah pelatihan dari penyampaian materi menjadi praktik terintegrasi di marketplace.

### 4.2 Requirement tambahan dari data survei

| ID | Requirement hasil survei | Aktor | Acceptance criteria | Prioritas | Diturunkan ke |
|---|---|---|---|---|---|
| SRV-01 | Pelatihan dan penjualan menggunakan satu akun serta satu alur aplikasi. | Seller | Seller dapat menyelesaikan materi, praktik, dan aktivitas toko tanpa membuat akun kedua. | P0 | SYS-01, SYS-24, SYS-32 |
| SRV-02 | Tugas pelatihan langsung dipraktikkan pada toko atau produk nyata. | Seller, dosen | Minimal satu tugas menghasilkan data nyata, misalnya profil toko, produk, harga, foto, atau target. | P0 | SYS-32, TRN-20 |
| SRV-03 | Seller mendapat pendampingan mentor melalui chat atau sesi konsultasi. | Seller, mentor | Seller dapat mengirim pertanyaan, menerima jawaban, dan melihat riwayat pendampingan. | P0 | SYS-31, TRN-19 |
| SRV-04 | Materi pelatihan tersedia dalam format video selain teks dan PDF. | Seller | Video dapat diputar atau ditautkan, progress menonton dapat dicatat, dan akses dibatasi peserta. | P0 | TRN-03 |
| SRV-05 | Seller dapat berdiskusi dan berbagi praktik dalam komunitas UMKM. | Seller | Ruang diskusi memiliki topik, anggota, pencarian, dan moderasi dasar. | P0 | SYS-22, TRN-11 |
| SRV-06 | Seller dapat menentukan target dan menerima pengingat konsisten. | Seller | Seller dapat mengatur target harian, menerima pengingat, dan melihat capaian aktual. | P0 | SYS-23, SYS-27, TRN-22 |
| SRV-07 | Sertifikat digital dapat diunduh, dibagikan, dan diverifikasi. | Seller, admin | Sertifikat memuat ID unik, peserta, program, tanggal, dan status verifikasi. | P0 | TRN-14, TRN-15 |
| SRV-08 | Materi disusun berdasarkan kendala utama UMKM: pemasaran digital, keuangan/operasional, dan inovasi produk. | Dosen, seller | Setiap jalur memiliki tujuan, materi, praktik, dan evaluasi yang terukur. | P0 | TRN-21 |
| SRV-09 | Sistem menyediakan informasi atau rujukan pembiayaan tanpa menjadi mesin pinjaman pada MVP. | Seller, admin | Hanya menampilkan program resmi, syarat, dan tautan; status penerimaan tidak dikelola aplikasi. | P2 | TRN-23 |
| SRV-10 | Antarmuka dibuat sederhana dan mobile-first sesuai profil responden. | Semua | Alur utama dapat diselesaikan pada ponsel tanpa perpindahan akun atau aplikasi. | P0 | NFR-06, NFR-07 |

Perubahan prioritas dari data survei:

- Komunitas seller dinaikkan dari P1 menjadi **P0** karena dipilih oleh 76,7% responden.
- Pendampingan mentor dan praktik terintegrasi ditetapkan **P0** karena menjawab kebutuhan yang paling langsung terhadap kesulitan konsistensi pascapelatihan.
- Informasi pembiayaan tetap **P2** karena kebutuhan modal tinggi, tetapi tidak boleh memperluas sistem menjadi layanan pinjaman tanpa proses risiko dan kepatuhan.

### 4.3 Kebutuhan fungsional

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
| SYS-22 | Komunitas seller | Seller | Seller dapat membuat atau mengikuti ruang diskusi UMKM dengan kontrol anggota. | P0 |
| SYS-23 | Dashboard seller | Seller | Seller melihat produk, pesanan, pembayaran, target, dan metrik penjualan. | P0 |
| SYS-24 | Pengelolaan pelatihan | Dosen | Dosen dapat mengelola program, modul, materi, sesi, peserta, evaluasi, dan sertifikat. | P0 |
| SYS-25 | Progres dan sertifikasi seller | Dosen, seller | Sistem menghitung progres, menilai kelulusan, dan mengaktifkan status Certified. | P0 |
| SYS-26 | Kontrol akses berdasarkan sertifikasi | Sistem | Seller yang belum memenuhi syarat tidak dapat membuka toko atau menerbitkan produk. | P0 |
| SYS-27 | Notifikasi | Semua | Pengguna menerima notifikasi akun, pelatihan, pembayaran, pesanan, dan sengketa. | P0 |
| SYS-28 | Console admin | Admin | Admin dapat mengelola seller, katalog, pembayaran, refund, sengketa, ulasan, dan laporan. | P0 |
| SYS-29 | Audit trail | Sistem/admin | Aktivitas kritis menyimpan aktor, waktu, alasan, dan perubahan nilai. | P0 |
| SYS-30 | Laporan dan analitik | Admin, manajemen | Sistem menyediakan laporan penjualan, onboarding, pelatihan, dan dampak program. | P1 |
| SYS-31 | Pendampingan mentor | Seller, mentor | Seller dapat berkonsultasi dengan mentor melalui chat, memperoleh jawaban, dan melihat riwayat pendampingan. | P0 |
| SYS-32 | Praktik terintegrasi | Seller, dosen | Tugas pelatihan dapat terhubung ke toko atau produk nyata dan diverifikasi oleh dosen atau sistem. | P0 |

### 4.4 Kebutuhan nonfungsional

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

## 5. Benchmark marketplace

Pembanding: Tokopedia, Shopee, Lazada, dan TikTok Shop. Fokus perbandingan adalah pengalaman pengguna yang umum terlihat, bukan audit sistem internal.

Keterangan: **Ada** = tersedia, **Sebagian** = ada tetapi belum lengkap, **Belum** = belum tersedia pada Binusian Market.

| Kapabilitas | Binusian Market saat ini | Tokopedia | Shopee | Lazada | TikTok Shop | Keputusan requirement |
|---|---|---|---|---|---|---|
| Katalog tanpa login | Belum | Ada | Ada | Ada | Ada | Wajib P0 untuk akuisisi pembeli. |
| Pencarian | Sebagian, nama produk | Ada | Ada | Ada | Ada | Tambahkan pencarian toko, kategori, dan filter. |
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

Implikasi utama:

1. Katalog, keranjang, dan checkout belum cukup membentuk marketplace tanpa siklus pesanan dan after-sales.
2. Pembeda Binusian Market berada pada onboarding, pelatihan, kurasi, dan komunitas seller.
3. Marketplace besar menyediakan fitur pertumbuhan setelah fondasi transaksi stabil. Prioritas awal bukan iklan, live commerce, atau gamifikasi.

## 6. Requirement pelatihan dibandingkan dengan BINUSMAYA

### 6.1 Posisi BINUSMAYA

BINUSMAYA adalah LMS dan portal akademik institusi. Pada bagian LMS, antarmuka publik menunjukkan pola course/period/class, jadwal kelas, attendance, forum, assignment, assessment, virtual class, article, video, link, SCORM, announcement, grade, dan daftar aktivitas/todo.

Fitur tersebut relevan sebagai acuan, tetapi Binusian Market tidak perlu membuat LMS kampus lengkap. Modul pelatihan hanya perlu mendukung perjalanan seller dari mengikuti materi sampai dinyatakan siap berjualan.

### 6.2 Perbandingan kapabilitas pembelajaran

Keterangan:

- **Ada:** terlihat atau secara jelas didukung.
- **Sebagian:** tersedia dalam bentuk sederhana.
- **Belum:** tidak ditemukan pada aplikasi saat ini.
- **Tidak relevan:** bukan tujuan utama sistem.
- **Perlu konfirmasi:** memerlukan akses akun atau dokumentasi internal.

| Kapabilitas | Binusian Market saat ini | BINUSMAYA | Analisis untuk Binusian Market |
|---|---|---|---|
| Struktur program dan modul | Sebagian: daftar pelatihan datar | Course, period, dan class | Perlu hierarki program -> modul -> sesi agar progres dan sertifikasi terukur. |
| Materi pembelajaran | Sebagian: hanya deskripsi teks | Article, video, link, SCORM, LTI | Tambahkan materi terstruktur dan unduhan yang aman. |
| Jadwal kelas | Sebagian: satu tanggal dan lokasi | Ongoing/upcoming class session | Perlu dukungan beberapa sesi dalam satu modul. |
| Pendaftaran kelas | Ada | Course/class membership | Pertahankan, tambahkan kapasitas, syarat, dan batas waktu daftar. |
| Absensi | Ada, manual oleh dosen | Attendance pada class/course | Pertahankan; tambahkan sesi, kode/QR, atau metode yang lebih sulit dipalsukan bila diperlukan. |
| Forum atau diskusi akademik | Ada diskusi seller, belum per kelas | Forum | Tambahkan diskusi per modul atau sesi, bukan menggantikan komunitas UMKM. |
| Tugas | Belum | Assignment | Diperlukan minimal checklist bisnis atau tugas unggah rencana usaha. |
| Kuis atau evaluasi | Belum | Assessment/quiz | Tambahkan post-test atau evaluasi kesiapan berjualan. |
| Penilaian | Belum, hanya hadir/tidak hadir | Grade dan assessment | Tambahkan skor, rubrik, batas lulus, dan catatan dosen. |
| Progres belajar | Sebagian: berdasarkan 10 kehadiran | Progress/grade/todo | Hitung dari materi, kehadiran, dan evaluasi yang diselesaikan. |
| Pengumuman | Sebagian: notifikasi pelatihan baru | Announcement | Tambahkan pengumuman per kelas dan notifikasi perubahan jadwal. |
| Kelas virtual | Belum, hanya chat | Virtual class/video conference | Integrasikan tautan video conference; tidak perlu membuat video platform sendiri. |
| Kalender dan deadline | Belum | Class schedule dan todo | Tampilkan jadwal, batas tugas, dan evaluasi pada dashboard seller. |
| Sertifikat | Ada, PDF yang diunggah dosen | Perlu konfirmasi; fokus utama LMS adalah course dan grade | Pertahankan karena dibutuhkan sebagai bukti kesiapan seller. |
| Laporan peserta | Sebagian | Grade dan attendance untuk kelas | Tambahkan laporan per program, modul, peserta, dan kelulusan. |
| Akses toko setelah lulus | **Ada, pembeda** | Tidak dirancang untuk akses marketplace | Pertahankan sebagai aturan bisnis utama Binusian Market. |
| Dampak penjualan peserta | Belum | Tidak relevan | Hubungkan kelulusan dengan pembukaan toko, transaksi, dan omzet seller. |
| Pendampingan mentor | Sebagian: chat dengan dosen tersedia | Forum dan komunikasi kelas; mentor assignment perlu konfirmasi | Tambahkan mentor yang dapat menjawab pertanyaan dan menilai praktik seller. |
| Praktik pada toko nyata | Belum | Assignment/assessment, tetapi bukan toko marketplace | Jadikan toko dan produk seller sebagai media praktik yang dinilai. |

### 6.3 Requirement pelatihan yang diturunkan

| ID | Requirement pelatihan | Alasan berdasarkan benchmark | Acceptance criteria | Prioritas |
|---|---|---|---|---|
| TRN-01 | Program pelatihan memiliki daftar modul dan urutan yang jelas. | BINUSMAYA membedakan course dan class; aplikasi saat ini menyimpan pelatihan secara datar. | Seller melihat progres per modul dan total program. | P0 |
| TRN-02 | Setiap modul dapat memiliki tujuan pembelajaran, deskripsi, durasi, materi, dan prasyarat. | Materi BINUSMAYA lebih kaya daripada deskripsi teks saat ini. | Modul tidak dapat diselesaikan tanpa memenuhi prasyarat yang ditetapkan. | P0 |
| TRN-03 | Dosen dapat mengunggah atau menautkan materi berupa teks, PDF, gambar, video, dan URL. | BINUSMAYA mendukung article, video, link, SCORM, dan LTI. | File privat terotorisasi; tautan eksternal diberi peringatan. | P0 |
| TRN-04 | Satu modul dapat memiliki satu atau beberapa sesi pertemuan. | Saat ini hanya ada satu kolom jadwal. | Jadwal, lokasi/tautan, fasilitator, dan status setiap sesi tercatat. | P0 |
| TRN-05 | Seller dapat mendaftar pada program/kelas selama pendaftaran dibuka. | Mengikuti pola course membership, tetapi lebih sederhana dari KRS kampus. | Tidak ada pendaftaran ganda; kapasitas dan waktu daftar divalidasi. | P0 |
| TRN-06 | Dosen mencatat kehadiran per sesi dan dapat mengubahnya sebelum sesi ditutup. | BINUSMAYA memiliki attendance; aplikasi saat ini sudah memiliki absensi manual. | Setelah ditutup, perubahan hanya dapat dilakukan admin dengan audit. | P0 |
| TRN-07 | Modul dapat memiliki kuis, tugas, atau checklist bisnis dengan nilai minimum kelulusan. | BINUSMAYA memiliki assessment dan assignment; aplikasi saat ini belum. | Nilai dan jawaban tersimpan; percobaan ulang mengikuti aturan dosen. | P0 |
| TRN-08 | Progres modul dihitung dari komponen yang diselesaikan, bukan hanya pendaftaran. | Kehadiran saja tidak membuktikan pemahaman materi. | Rumus progres ditampilkan; komponen yang belum dinilai menghasilkan status pending. | P0 |
| TRN-09 | Progres program ditampilkan pada dashboard seller dan dosen. | BINUSMAYA memiliki course progress/todo; aplikasi saat ini sudah memiliki indikator sederhana. | Persentase, modul selesai, tugas tertunda, dan langkah berikutnya terlihat. | P0 |
| TRN-10 | Dosen dapat melihat peserta, kehadiran, nilai, progres, dan status kelulusan. | Pola class management BINUSMAYA. | Data dapat difilter per program/modul; akses dibatasi pada kelas dosen. | P0 |
| TRN-11 | Sistem memiliki diskusi per modul atau pengumuman kelas. | BINUSMAYA memiliki forum dan announcement. | Dosen dapat membuat pengumuman; peserta dapat bertanya pada modul terkait. | P1 |
| TRN-12 | Seller mendapatkan notifikasi jadwal, materi baru, batas tugas, dan hasil evaluasi. | Pola LMS memiliki todo dan class schedule. | Notifikasi tidak menggandakan aksi bisnis dan menaut ke halaman yang tepat. | P0 |
| TRN-13 | Modul mendukung sesi kelas virtual melalui tautan video conference. | BINUSMAYA memiliki virtual class; aplikasi saat ini hanya memiliki chat. | Tautan hanya terlihat peserta terdaftar; dosen dapat memperbarui tautan. | P1 |
| TRN-14 | Sistem mengeluarkan sertifikat setelah seluruh syarat program terpenuhi. | Sertifikat menjadi penghubung ke akses toko. | Sertifikat memiliki ID unik, tanggal, program, peserta, dan dapat diverifikasi. | P0 |
| TRN-15 | Status seller menjadi Certified hanya setelah kelulusan disetujui dosen atau aturan otomatis. | BINUSMAYA memisahkan proses pembelajaran dan administrasi akademik. | Perubahan status memiliki audit dan alasan; pencabutan menonaktifkan akses jual. | P0 |
| TRN-16 | Manajemen dapat melihat laporan pelatihan dan dampak bisnis peserta. | BINUSMAYA menyediakan data kelas; Binusian Market dapat melangkah ke outcome penjualan. | Laporan menghubungkan kelulusan dengan toko, transaksi, dan omzet secara agregat. | P1 |
| TRN-17 | Materi dan aturan penilaian memiliki versi. | Perubahan kurikulum jangan mengubah riwayat kelulusan peserta lama. | Kelulusan menyimpan versi program dan aturan yang berlaku saat itu. | P1 |
| TRN-18 | Data peserta dapat diimpor/diekspor atau disinkronkan dengan BINUSMAYA bila diperlukan. | Sebagian peserta mungkin sudah memiliki akun kampus. | Integrasi hanya dibuat setelah API/SSO resmi dan kebutuhan data disepakati. | P2 |
| TRN-19 | Seller mendapat pendampingan mentor melalui chat atau sesi konsultasi. | 53,3% responden memilih pendampingan; BINUSMAYA memiliki komunikasi kelas yang dapat dijadikan acuan. | Mentor ditetapkan per program; pertanyaan, jawaban, dan umpan balik tersimpan. | P0 |
| TRN-20 | Tugas pelatihan menghasilkan artefak nyata pada toko, produk, target, atau promosi seller. | 12 dari 15 peserta pelatihan sulit konsisten karena tidak ada media praktik langsung. | Dosen dapat melihat dan menilai artefak; sistem menandai tugas selesai berdasarkan hasil verifikasi. | P0 |
| TRN-21 | Tersedia jalur materi pemasaran digital, keuangan/operasional, dan inovasi produk. | Ketiga kendala termasuk empat terbesar dalam survei. | Setiap jalur memiliki materi, praktik, evaluasi, dan indikator penyelesaian. | P0 |
| TRN-22 | Seller menerima pengingat praktik dan target setelah pelatihan selesai. | 46,7% memilih pengingat target; 12 peserta pelatihan mengalami kesulitan konsistensi. | Pengingat dapat diatur, dibatasi agar tidak spam, dan menaut ke target atau tugas berikutnya. | P0 |
| TRN-23 | Program menampilkan informasi pembiayaan atau pendampingan modal yang terverifikasi. | Keterbatasan modal dipilih oleh 56,7% responden. | Aplikasi menampilkan sumber resmi dan syarat; aplikasi tidak menjanjikan pinjaman atau menerima keputusan kredit. | P2 |

## 7. Keputusan arsitektur pelatihan

Ada tiga pilihan yang perlu dipilih sebelum implementasi:

| Pilihan | Kelebihan | Keterbatasan | Penggunaan yang disarankan |
|---|---|---|---|
| A. Modul pelatihan ringan di Binusian Market | Menyatu dengan onboarding seller dan kontrol toko; sederhana untuk UMKM eksternal. | Harus membangun materi, evaluasi, dan laporan sendiri. | **Rekomendasi utama untuk pilot UMKM.** |
| B. Integrasi langsung dengan BINUSMAYA | Memanfaatkan LMS, kelas, materi, nilai, dan akun kampus. | Bergantung pada SSO/API resmi dan tidak semua peserta adalah pengguna kampus. | Digunakan jika seluruh peserta memiliki akun institusi dan integrasi resmi tersedia. |
| C. Hybrid | Konten/kelas berjalan di BINUSMAYA, status kelulusan disinkronkan ke marketplace. | Kompleks secara integrasi, konsistensi data, dan pemetaan course. | Digunakan setelah pilot atau jika program pelatihan resmi memang berada di BINUSMAYA. |

Untuk pilot, pilihan A lebih sesuai. Binusian Market tidak perlu membuat LMS penuh, tetapi minimal harus memiliki:

1. Program dan modul.
2. Materi pembelajaran.
3. Sesi dan absensi.
4. Satu evaluasi atau tugas minimum.
5. Progres dan kelulusan.
6. Sertifikat.
7. Laporan dosen.
8. Aturan yang menghubungkan kelulusan dengan pembukaan toko.

Full LMS features seperti KRS, transkrip, keuangan akademik, pengelolaan semester kampus, dan administrasi wisuda tidak termasuk ruang lingkup.

## 8. Perubahan aturan sertifikasi yang disarankan

Aturan saat ini:

```text
10 pelatihan unik + dosen menandai hadir + sesi ditutup = Certified
```

Aturan yang disarankan:

```text
Seluruh modul wajib selesai
+ minimum kehadiran terpenuhi
+ evaluasi/tugas mencapai nilai minimum
+ dosen menyetujui kelulusan
= Certified Seller
```

Sertifikasi tetap boleh menggunakan aturan 10 modul untuk pilot, dengan syarat setiap modul minimal memiliki:

- Materi yang dapat dipelajari.
- Satu sesi yang tercatat.
- Absensi.
- Evaluasi singkat atau checklist kesiapan berjualan.

Tujuan perubahan ini adalah memastikan status Certified bermakna, bukan hanya hasil klik daftar dan pencatatan hadir.

## 9. Gap aplikasi saat ini

| Area | Kondisi saat ini | Gap utama |
|---|---|---|
| Transaksi | Keranjang dan checkout tersedia. | Belum ada siklus order lengkap, alamat snapshot, pembatalan, refund, dan pemenuhan. |
| Pembayaran | Bukti bayar diunggah. | Bukti langsung mengubah status menjadi selesai; belum ada review dan ledger. |
| Stok | Stok dikurangi saat checkout. | Belum ada validasi/reservasi stok yang mencegah overselling. |
| Katalog | Pencarian nama dan kategori sederhana. | Belum ada katalog publik, filter, halaman toko, dan variasi produk. |
| Kepercayaan | Ada label Certified. | Belum ada ulasan, sengketa, perlindungan pembeli, dan moderasi. |
| Admin | Belum tersedia. | Tidak ada operator untuk verifikasi, refund, sengketa, dan pengawasan. |
| Pelatihan | Sesi, absensi, progres 10 modul, dan sertifikat dasar. | Belum ada materi terstruktur, evaluasi, nilai, hierarki program, kalender, dan laporan pembelajaran. |
| Sertifikasi | Berdasarkan kehadiran dan sesi ditutup. | Belum membuktikan pemahaman materi atau kesiapan operasional seller. |
| Komunitas | Chat dan ruang diskusi seller tersedia. | Belum ada moderasi dan pelaporan yang lengkap. |
| Pendampingan | Chat dengan dosen tersedia. | Belum ada penugasan mentor, riwayat konsultasi terstruktur, dan umpan balik praktik. |
| Praktik pascapelatihan | Materi dan sesi tersedia secara terpisah dari toko. | Belum ada tugas yang menghasilkan dan menilai artefak toko nyata. |

## 10. Prioritas implementasi

### Tahap 0 - Menutup transaksi dan fondasi pelatihan

- Admin, verifikasi seller, dan audit trail.
- Parent order, suborder, snapshot alamat, stok atomik, dan pemenuhan.
- Pembayaran berstatus menunggu verifikasi dan ledger.
- Riwayat pesanan, pembatalan, refund, sengketa dasar, dan ulasan.
- Program pelatihan, modul, materi, evaluasi, progres, dan sertifikat.
- Modul video, komunitas seller, pendampingan mentor, dan tugas praktik yang terhubung ke toko nyata.
- Pengingat target dan praktik pascapelatihan untuk menjaga konsistensi.

### Tahap 1 - Public beta

- Filter lanjutan, halaman toko, varian, voucher, dan analytics seller.
- Forum/pengumuman per kelas, kalender, dan kelas virtual.
- Laporan pelatihan dan dampak penjualan.
- Moderasi konten dan preferensi notifikasi.
- Pengukuran hubungan pelatihan, pembukaan toko, transaksi, dan omzet seller.

### Tahap 2 - Integrasi dan pertumbuhan

- SSO atau sinkronisasi BINUSMAYA jika diperlukan.
- Rekomendasi produk, loyalty, dan social commerce.
- Otomasi payout dan integrasi pengiriman/pembayaran yang lebih lengkap.
- Direktori program pembiayaan yang terverifikasi, tanpa menjadikan aplikasi sebagai mesin pinjaman.

## 11. Kesimpulan

1. Requirement sistem harus dimulai dari alur transaksi dan onboarding seller, bukan fitur promosi.
2. Marketplace serupa menunjukkan bahwa katalog, pembayaran, riwayat pesanan, after-sales, dan reputasi adalah satu kesatuan pengalaman.
3. BINUSMAYA menunjukkan bahwa modul pelatihan yang baik memerlukan struktur course/class, materi, jadwal, absensi, evaluasi, nilai, progres, komunikasi, dan pelaporan.
4. Survei 30 UMKM menunjukkan kebutuhan yang kuat terhadap satu aplikasi terintegrasi, komunitas, mentor, modul video, pengingat target, dan sertifikat digital.
5. Pelatihan harus aplikatif. Tugas membuat toko, produk, harga, foto, target, dan promosi lebih relevan daripada materi teori saja.
6. Binusian Market tidak perlu menyalin seluruh BINUSMAYA. Modul pelatihan ringan sudah memadai jika materi, evaluasi, progres, sertifikasi, dan akses toko terhubung.
7. Pembeda utama Binusian Market adalah sertifikasi yang terhubung langsung dengan izin berjualan dan pengukuran dampak UMKM, bukan LMS akademik yang lengkap.

## 12. Referensi

- [BINUSMAYA](https://binusmaya.binus.ac.id/)
- [Tokopedia](https://www.tokopedia.com/)
- [Shopee Indonesia](https://shopee.co.id/)
- [Lazada Indonesia](https://www.lazada.co.id/)
- [TikTok Shop Seller Center Indonesia](https://seller-id.tiktok.com/)
- [UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi](https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022)
- [WCAG 2.1](https://www.w3.org/TR/WCAG21/)
- Data primer: *Kuesioner Analisis Kebutuhan Aplikasi Marketplace Berbasis Pelatihan untuk UMKM (Jawaban)*, 30 respons, diolah secara agregat tanpa menampilkan identitas usaha.

Referensi aplikasi serupa digunakan untuk membandingkan kapabilitas pengalaman pengguna, bukan mereplikasi desain atau sistem internalnya.
