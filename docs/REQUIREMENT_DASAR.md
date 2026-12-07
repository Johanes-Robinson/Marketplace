# Requirement Dasar dan Kebutuhan Pengguna Binusian Market

**Versi:** 1.0  
**Tanggal:** 17 November 2026  
**Status:** Draft untuk validasi  
**Sistem yang dianalisis:** Binusian Market  
**Ruang lingkup:** Produk fisik UMKM binaan BINUS, pembeli umum, pelatihan seller, dan pembayaran QRIS manual untuk pilot

## 1. Struktur dokumen

Dokumen ini menyatukan dua kelompok requirement dalam satu laporan, tetapi sumber dan batasannya dipisahkan dengan jelas.

| Bagian | Isi | Sumber |
|---|---|---|
| Bagian A | Requirement dasar, benchmark marketplace, dan benchmark pelatihan dengan BINUSMAYA | Alur bisnis, analisis aplikasi serupa, dan pola LMS |
| Bagian B | Requirement berdasarkan kebutuhan pengguna | Survei 30 UMKM |
| Bagian C | Prioritas, gap, dan roadmap gabungan | Sintesis Bagian A dan Bagian B |

Requirement pada Bagian A menjelaskan kemampuan minimum yang umum dibutuhkan sistem. Requirement pada Bagian B menjelaskan kebutuhan spesifik pengguna yang menjadi dasar prioritas tambahan. Kode requirement menggunakan awalan `SYS` untuk sistem, `NFR` untuk nonfungsional, `TRN` untuk pelatihan, dan `SRV` untuk hasil survei.

## 2. Konteks, batasan, dan aktor

### 2.1 Batasan

- Binusian Market adalah marketplace terkurasi untuk UMKM binaan BINUS.
- Seller harus menyelesaikan pelatihan sebelum dapat membuka toko.
- Satu seller memiliki satu toko pada versi awal.
- Satu checkout dapat berisi produk dari beberapa seller.
- Produk yang dijual pada MVP adalah produk fisik.
- Kategori jasa dapat ditampilkan sebagai informasi, tetapi belum masuk alur checkout.
- Pembayaran QRIS manual diperbolehkan selama pilot dengan verifikasi seller/admin.
- BINUSMAYA adalah acuan LMS kampus, bukan pesaing langsung marketplace.
- Perbandingan aplikasi lain berfokus pada pengalaman pengguna yang umum terlihat, bukan audit sistem internal.

### 2.2 Aktor

| Aktor | Tanggung jawab utama |
|---|---|
| Pembeli | Mencari produk, checkout, membayar, memantau pesanan, mengajukan masalah, dan memberi ulasan. |
| Seller | Mengikuti pelatihan, membuka toko, mengelola produk, memproses pesanan, dan memantau performa. |
| Dosen/mentor | Membuat materi dan sesi, mengelola peserta, memberi umpan balik, menilai, dan menerbitkan sertifikasi. |
| Admin platform | Memverifikasi seller, mengawasi katalog, menangani pembayaran, refund, sengketa, dan laporan. |
| Manajemen program | Melihat laporan agregat pelatihan, penjualan, dan dampak program UMKM. |
| Sistem pembayaran/pengiriman | Menyediakan callback pembayaran atau data resi jika integrasi digunakan. |

### 2.3 Skala prioritas

- **P0:** wajib sebelum pilot yang memproses uang nyata.
- **P1:** wajib untuk public beta.
- **P2:** pengembangan setelah alur inti stabil.

## Bagian A - Requirement Dasar dan Benchmark Aplikasi Serupa

Bagian ini tidak menggunakan data survei sebagai dasar. Isinya adalah requirement dasar dan pembanding terhadap aplikasi marketplace serta LMS yang sudah mapan.

### A.1 Requirement fungsional dasar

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

### A.2 Requirement nonfungsional dasar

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

### A.3 Benchmark marketplace serupa

Pembanding: Tokopedia, Shopee, Lazada, dan TikTok Shop. Penilaian berfokus pada kapabilitas pengalaman pengguna yang umum terlihat.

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

Insight benchmark marketplace:

1. Marketplace yang matang memiliki siklus transaksi tertutup, bukan hanya katalog dan tombol bayar.
2. Kepercayaan dibangun melalui verifikasi, riwayat transaksi, ulasan, perlindungan pembeli, dan sengketa.
3. Fitur pertumbuhan seperti iklan dan loyalty tidak boleh mendahului fondasi transaksi.
4. Pembeda Binusian Market berada pada onboarding, pelatihan, kurasi, dan komunitas seller.

### A.4 Benchmark pelatihan dengan BINUSMAYA

BINUSMAYA adalah LMS dan portal akademik institusi. Pada bagian LMS, antarmuka publik menunjukkan pola course/period/class, jadwal kelas, attendance, forum, assignment, assessment, virtual class, article, video, link, SCORM, announcement, grade, dan daftar aktivitas/todo.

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

### A.5 Requirement pelatihan dasar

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

### A.6 Kesimpulan Bagian A

Requirement dasar menekankan transaksi tertutup, kepercayaan, pengelolaan seller, serta pembelajaran yang terstruktur. BINUSMAYA menunjukkan kelengkapan proses pembelajaran, sedangkan marketplace serupa menunjukkan pentingnya pesanan, pembayaran, after-sales, dan reputasi. Binusian Market tidak perlu menyalin seluruh LMS atau marketplace besar; sistem perlu memadukan fondasi tersebut dengan sertifikasi seller sebagai pembeda.

## Bagian B - Requirement Berdasarkan Kebutuhan Pengguna

Bagian ini hanya memuat requirement yang berasal dari survei UMKM. Data tidak menampilkan nama usaha atau identitas responden.

### B.1 Metode survei

- Jumlah respons: 30 UMKM.
- Periode respons: Agustus-Oktober 2026.
- Pengolahan: frekuensi, persentase, rata-rata, median, dan distribusi jawaban.
- Skala persepsi: 1 sampai 5.
- Pertanyaan pilihan ganda dapat memiliki lebih dari satu jawaban.
- Hasil bersifat deskriptif dan belum mewakili seluruh UMKM Indonesia.

### B.2 Profil dan kondisi responden

| Profil | Kategori utama | Jumlah | Persentase |
|---|---|---:|---:|
| Bidang usaha | Fashion / pakaian | 14 | 46,7% |
| Bidang usaha | Kuliner / makanan dan minuman | 10 | 33,3% |
| Bidang usaha | Jasa | 3 | 10,0% |
| Bidang usaha | Kerajinan / kriya | 2 | 6,7% |
| Pendidikan | SMA/SMK/sederajat | 15 | 50,0% |
| Pendidikan | Diploma D3 | 9 | 30,0% |
| Pendidikan | S1/S2/S3 | 6 | 20,0% |
| Digital | Sudah berjualan online | 28 | 93,3% |
| Pelatihan | Pernah mengikuti | 15 | 50,0% |
| Pelatihan | Belum pernah mengikuti | 15 | 50,0% |

### B.3 Kendala usaha

| Kendala | Jumlah | Persentase | Implikasi |
|---|---:|---:|---|
| Keterbatasan modal usaha | 17 | 56,7% | Literasi keuangan dan rujukan pembiayaan; bukan mesin pinjaman pada MVP. |
| Kurangnya pemahaman pemasaran digital | 14 | 46,7% | Jalur pembelajaran pemasaran digital yang dipraktikkan di toko. |
| Kurangnya keterampilan keuangan/operasional | 13 | 43,3% | Materi, checklist, dan target operasional sederhana. |
| Sulit melakukan inovasi/variasi produk | 12 | 40,0% | Materi inovasi produk dan panduan katalog. |

### B.4 Fitur yang dipilih pengguna

| Fitur | Jumlah | Persentase | Prioritas user |
|---|---:|---:|---|
| Ruang diskusi antar-pelaku UMKM | 23 | 76,7% | P0 |
| Pendampingan live chat dengan mentor | 16 | 53,3% | P0 |
| Pengingat target harian | 14 | 46,7% | P0 |
| Modul video | 9 | 30,0% | P0 |
| Sertifikat digital siap dipajang | 7 | 23,3% | P0 |

### B.5 Pengalaman pelatihan dan persepsi

Sebanyak 11 dari 15 peserta pelatihan menerima materi yang lebih banyak teori. Sebanyak 12 dari 15 peserta menyatakan sulit menjaga konsistensi karena tidak ada wadah praktik langsung.

| Pertanyaan | Rata-rata | Jawaban 4-5 | Interpretasi |
|---|---:|---:|---|
| Kesulitan karena belajar dan berjualan di platform terpisah | 3,63 | 16 dari 30 | Integrasi satu aplikasi relevan. |
| Ketertarikan pada marketplace dengan pelatihan terintegrasi | 4,03 | 22 dari 30 | Minat tinggi, tetapi dua responden memberi nilai 1. |
| Keyakinan pelatihan aplikatif meningkatkan pendapatan | 3,93 | 17 dari 30 | Perlu diukur terhadap hasil usaha nyata. |

### B.6 Requirement berdasarkan kebutuhan pengguna

| ID | Requirement | Aktor | Acceptance criteria | Prioritas |
|---|---|---|---|---|
| SRV-01 | Pelatihan dan penjualan menggunakan satu akun serta satu alur aplikasi. | Seller | Seller dapat menyelesaikan materi, praktik, dan aktivitas toko tanpa membuat akun kedua. | P0 |
| SRV-02 | Tugas pelatihan langsung dipraktikkan pada toko atau produk nyata. | Seller, dosen | Minimal satu tugas menghasilkan data nyata berupa profil toko, produk, harga, foto, atau target. | P0 |
| SRV-03 | Seller mendapat pendampingan mentor melalui chat atau sesi konsultasi. | Seller, mentor | Pertanyaan, jawaban, dan umpan balik tersimpan dan dapat dilihat kembali. | P0 |
| SRV-04 | Materi pelatihan tersedia dalam format video selain teks dan PDF. | Seller | Video dapat diputar atau ditautkan dan aksesnya dibatasi peserta. | P0 |
| SRV-05 | Seller dapat berdiskusi dan berbagi praktik dalam komunitas UMKM. | Seller | Ruang diskusi memiliki topik, anggota, pencarian, dan moderasi dasar. | P0 |
| SRV-06 | Seller dapat menentukan target dan menerima pengingat konsisten. | Seller | Target, pengingat, dan capaian aktual terlihat pada dashboard. | P0 |
| SRV-07 | Sertifikat digital dapat diunduh, dibagikan, dan diverifikasi. | Seller, admin | Sertifikat memuat ID unik, peserta, program, tanggal, dan status verifikasi. | P0 |
| SRV-08 | Materi disusun berdasarkan kendala pemasaran digital, keuangan/operasional, dan inovasi produk. | Dosen, seller | Setiap jalur memiliki tujuan, materi, praktik, evaluasi, dan indikator penyelesaian. | P0 |
| SRV-09 | Sistem menyediakan informasi atau rujukan pembiayaan tanpa menjadi mesin pinjaman pada MVP. | Seller, admin | Hanya menampilkan program resmi, syarat, dan tautan; keputusan penerimaan tidak dikelola aplikasi. | P2 |
| SRV-10 | Antarmuka dibuat sederhana dan mobile-first sesuai profil responden. | Semua | Alur utama dapat diselesaikan pada ponsel tanpa perpindahan akun atau aplikasi. | P0 |

### B.7 Requirement implementasi turunan

| ID | Requirement | Keterkaitan | Acceptance criteria | Prioritas |
|---|---|---|---|---|
| SYS-31 | Pendampingan mentor | SRV-03 | Seller dapat berkonsultasi dengan mentor, menerima jawaban, dan melihat riwayat. | P0 |
| SYS-32 | Praktik terintegrasi | SRV-01, SRV-02 | Tugas pelatihan terhubung ke toko/produk nyata dan diverifikasi dosen atau sistem. | P0 |
| TRN-19 | Pendampingan mentor dan umpan balik | SRV-03 | Mentor ditetapkan per program; pertanyaan, jawaban, dan umpan balik tersimpan. | P0 |
| TRN-20 | Tugas menghasilkan artefak toko nyata | SRV-02 | Dosen dapat melihat dan menilai artefak; tugas selesai setelah verifikasi. | P0 |
| TRN-21 | Jalur pemasaran, keuangan/operasional, dan inovasi produk | SRV-08 | Setiap jalur memiliki materi, praktik, evaluasi, dan indikator penyelesaian. | P0 |
| TRN-22 | Pengingat praktik dan target pascapelatihan | SRV-06 | Pengingat dapat diatur, dibatasi agar tidak spam, dan menaut ke tindakan berikutnya. | P0 |
| TRN-23 | Informasi pembiayaan atau pendampingan modal | SRV-09 | Aplikasi menampilkan sumber resmi dan syarat tanpa menjanjikan pinjaman. | P2 |

### B.8 Matriks keterlacakan

| Temuan pengguna | Requirement |
|---|---|
| 28 dari 30 sudah berjualan online dan pemisahan platform dirasakan menyulitkan | SRV-01, SRV-10 |
| 12 dari 15 peserta pelatihan sulit konsisten tanpa media praktik | SRV-02, SRV-06, SYS-32, TRN-20, TRN-22 |
| 16 responden memilih pendampingan mentor | SRV-03, SYS-31, TRN-19 |
| 23 responden memilih komunitas | SRV-05 |
| 9 responden memilih modul video | SRV-04 |
| 7 responden memilih sertifikat digital | SRV-07 |
| Pemasaran digital, keuangan, dan inovasi termasuk kendala terbesar | SRV-08, TRN-21 |
| 17 responden memilih keterbatasan modal | SRV-09, TRN-23 |
| Minat integrasi memperoleh rata-rata 4,03 | SRV-01 |

### B.9 Kesimpulan Bagian B

Kebutuhan pengguna paling kuat adalah satu aplikasi terintegrasi, komunitas, pendampingan mentor, pengingat target, video, dan sertifikat digital. Pelatihan harus aplikatif dengan tugas pada toko nyata. Keterbatasan modal tinggi, tetapi perlu ditangani melalui literasi dan rujukan, bukan dengan memperluas MVP menjadi layanan pinjaman.

## Bagian C - Sintesis dan Prioritas Gabungan

### C.1 Perbedaan penggunaan kedua bagian

| Aspek | Bagian A - Requirement dasar | Bagian B - Kebutuhan pengguna |
|---|---|---|
| Dasar | Alur bisnis dan benchmark aplikasi | Jawaban 30 UMKM |
| Tujuan | Menentukan kemampuan minimum sistem | Menentukan kebutuhan dan prioritas pengguna |
| Contoh hasil | Katalog, order, pembayaran, sertifikat, keamanan | Mentor, komunitas, praktik toko, pengingat, video |
| Sifat | Baseline yang perlu dimiliki | Kebutuhan spesifik yang memperkuat baseline |

### C.2 Prioritas pilot gabungan

1. Menutup transaksi: order, pembayaran tervalidasi, stok, pemenuhan, refund, dan audit.
2. Menyediakan admin, verifikasi seller, moderasi, dan perlindungan pengguna.
3. Menyediakan pelatihan terstruktur dengan materi, sesi, absensi, evaluasi, progres, dan sertifikat.
4. Menyediakan praktik toko nyata, mentor, komunitas, video, dan pengingat target sesuai kebutuhan survei.
5. Menyediakan katalog publik, halaman toko, ulasan, dan pengalaman mobile-first.

### C.3 Roadmap

| Tahap | Fokus |
|---|---|
| Tahap 0 | Transaksi, admin, sertifikasi, materi, evaluasi, mentor, komunitas, praktik toko, dan pengingat. |
| Tahap 1 | Filter lanjutan, varian, voucher, analytics, forum kelas, kelas virtual, dan laporan dampak. |
| Tahap 2 | Sinkronisasi BINUSMAYA, rekomendasi, social commerce, payout otomatis, dan direktori pembiayaan. |

### C.4 Gap utama aplikasi saat ini

| Area | Gap |
|---|---|
| Transaksi | Belum ada siklus order, snapshot alamat, pembatalan, refund, dan pemenuhan lengkap. |
| Pembayaran | Bukti bayar saat ini langsung mengubah status; belum ada review dan ledger. |
| Stok | Belum ada reservasi atomik yang mencegah overselling. |
| Katalog | Belum ada katalog publik, filter, halaman toko, dan varian. |
| Kepercayaan | Belum ada ulasan, sengketa, moderasi, dan pengawasan admin. |
| Pelatihan | Belum ada materi terstruktur, evaluasi, nilai, hierarki program, dan kalender. |
| Kebutuhan pengguna | Belum ada mentor terstruktur, praktik toko, video, dan follow-up pascapelatihan. |

## Kesimpulan Akhir

1. Bagian A menetapkan fondasi sistem yang mengacu pada praktik marketplace dan LMS yang sudah terbukti.
2. Bagian B menetapkan kebutuhan spesifik UMKM yang tidak boleh diasumsikan hanya dari benchmark.
3. Requirement dasar yang paling kritis adalah transaksi tertutup, pembayaran tervalidasi, admin, kepercayaan, dan pelatihan terstruktur.
4. Requirement pengguna yang paling kritis adalah integrasi belajar-menjual, pendampingan mentor, komunitas, praktik toko nyata, video, dan pengingat.
5. Binusian Market perlu memadukan keduanya agar bukan hanya marketplace lain, tetapi ekosistem pelatihan yang berdampak pada penjualan UMKM.

## Referensi

- [BINUSMAYA](https://binusmaya.binus.ac.id/)
- [Tokopedia](https://www.tokopedia.com/)
- [Shopee Indonesia](https://shopee.co.id/)
- [Lazada Indonesia](https://www.lazada.co.id/)
- [TikTok Shop Seller Center Indonesia](https://seller-id.tiktok.com/)
- [UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi](https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022)
- [WCAG 2.1](https://www.w3.org/TR/WCAG21/)
- Data primer: *Kuesioner Analisis Kebutuhan Aplikasi Marketplace Berbasis Pelatihan untuk UMKM (Jawaban)*, 30 respons, diolah secara agregat.
