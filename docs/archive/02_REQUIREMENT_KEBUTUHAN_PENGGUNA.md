# Requirement Berdasarkan Kebutuhan Pengguna

**Versi:** 1.0  
**Tanggal:** 17 November 2026  
**Status:** Draft untuk validasi  
**Sistem yang dianalisis:** Binusian Market  
**Ruang lingkup:** Kebutuhan UMKM berdasarkan kuesioner analisis kebutuhan aplikasi marketplace berbasis pelatihan  
**Dokumen pendamping:** Requirement Dasar dan Benchmark Aplikasi Serupa

## 1. Tujuan dokumen

Dokumen ini memisahkan kebutuhan yang berasal dari data pengguna dari requirement pembanding aplikasi. Hasil survei diolah menjadi requirement yang dapat dilacak, diprioritaskan, dan diuji.

Isi dokumen:

1. Profil responden dan kondisi usaha.
2. Kendala usaha yang paling sering dialami.
3. Fitur yang dipilih pengguna.
4. Persepsi terhadap integrasi pelatihan dan marketplace.
5. Requirement hasil survei.
6. Keterkaitan dengan requirement sistem dan pelatihan pada dokumen dasar.

## 2. Metode dan batas analisis

- Sumber data: **Kuesioner Analisis Kebutuhan Aplikasi Marketplace Berbasis Pelatihan untuk UMKM (Jawaban)**.
- Jumlah respons: **30 UMKM**.
- Periode respons: Agustus-Oktober 2026.
- Pengolahan: statistik deskriptif berupa frekuensi, persentase, rata-rata, median, dan distribusi jawaban.
- Skala persepsi: 1 sampai 5, dengan 1 sebagai penilaian paling rendah dan 5 paling tinggi.
- Pertanyaan pilihan ganda dapat memiliki lebih dari satu jawaban, sehingga total persentase tidak selalu 100%.
- Nama usaha dan identitas responden tidak ditampilkan dalam dokumen.
- Analisis bersifat deskriptif dan belum dapat digeneralisasi ke seluruh UMKM Indonesia.

## 3. Profil responden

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

Karakter dominan responden adalah pelaku fashion dan kuliner yang sudah memiliki kanal digital. Kebutuhan sistem tidak boleh mengasumsikan pengguna baru mengenal internet; masalah utama lebih banyak pada praktik bisnis, konsistensi, dan integrasi tools.

## 4. Kendala usaha

| Kendala | Jumlah | Persentase | Dampak pada requirement |
|---|---:|---:|---|
| Keterbatasan modal usaha | 17 | 56,7% | Sediakan literasi keuangan dan informasi program pembiayaan, tanpa membangun mesin pinjaman pada MVP. |
| Kurangnya pemahaman pemasaran digital | 14 | 46,7% | Sediakan jalur pembelajaran pemasaran digital yang dipraktikkan langsung di toko. |
| Kurangnya keterampilan manajemen keuangan/operasional | 13 | 43,3% | Tambahkan materi, checklist, dan target operasional sederhana. |
| Sulit melakukan inovasi/variasi produk | 12 | 40,0% | Tambahkan materi inovasi produk dan panduan pengelolaan katalog. |

Modal merupakan kendala yang paling sering dipilih. Namun, Binusian Market tidak boleh langsung memperluas ruang lingkup menjadi pemberi pinjaman. Pada tahap awal, sistem hanya perlu menyediakan literasi, rujukan program resmi, dan pencatatan performa usaha yang dapat membantu pengajuan program pendampingan.

## 5. Fitur yang dibutuhkan pengguna

| Fitur | Jumlah | Persentase | Prioritas |
|---|---:|---:|---|
| Ruang diskusi antar-pelaku UMKM | 23 | 76,7% | P0 |
| Pendampingan live chat dengan mentor | 16 | 53,3% | P0 |
| Pengingat target harian | 14 | 46,7% | P0 |
| Modul video | 9 | 30,0% | P0 sebagai format materi |
| Sertifikat digital siap dipajang | 7 | 23,3% | P0 |

Urutan pilihan menunjukkan bahwa responden membutuhkan pendampingan berkelanjutan, bukan hanya akses materi. Komunitas, mentor, dan pengingat target menguatkan kebutuhan fitur retensi dan tindak lanjut setelah pelatihan.

## 6. Pengalaman pelatihan dan konsistensi

| Temuan | Jumlah | Persentase |
|---|---:|---:|
| Responden yang pernah mengikuti pelatihan | 15 | 50,0% |
| Materi yang diterima lebih banyak teori/konsep | 11 dari 15 | 73,3% |
| Materi seimbang antara teori dan praktik | 4 dari 15 | 26,7% |
| Sulit konsisten karena tidak ada wadah praktik langsung | 12 dari 15 | 80,0% |
| Mampu mempraktikkan secara mandiri | 3 dari 15 | 20,0% |

Sebanyak 12 dari 15 peserta pelatihan menyatakan kesulitan menjaga konsistensi karena tidak memiliki wadah praktik langsung. Temuan ini mendukung requirement pelatihan yang menghubungkan materi dengan tugas nyata pada toko, produk, harga, foto, target, dan promosi.

## 7. Persepsi pengguna terhadap integrasi

| Pertanyaan | Rata-rata | Jawaban 4-5 | Jawaban 3 | Jawaban 1-2 | Interpretasi |
|---|---:|---:|---:|---:|---|
| Kesulitan beradaptasi dengan platform belajar dan berjualan yang terpisah | 3,63 | 16 | 12 | 2 | Pemisahan sistem dirasakan cukup menyulitkan. |
| Ketertarikan pada marketplace dengan pelatihan terintegrasi | 4,03 | 22 | 6 | 2 | Minat tinggi, tetapi tidak bulat. |
| Keyakinan bahwa pelatihan aplikatif meningkatkan pendapatan | 3,93 | 17 | 12 | 1 | Pelatihan praktik diyakini membantu dan perlu diukur terhadap hasil nyata. |

Minat terhadap aplikasi terintegrasi tinggi, tetapi dua responden memberi nilai terendah. Sistem tetap harus menyediakan alur sederhana, alasan nilai, dan kesempatan pengguna untuk mengikuti pelatihan tanpa dipaksa menggunakan seluruh fitur sekaligus.

## 8. Requirement berdasarkan kebutuhan pengguna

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

## 9. Requirement implementasi turunan

### 9.1 Requirement sistem

| ID | Requirement | Keterkaitan survei | Acceptance criteria | Prioritas |
|---|---|---|---|---|
| SYS-31 | Pendampingan mentor | SRV-03 | Seller dapat berkonsultasi dengan mentor melalui chat, menerima jawaban, dan melihat riwayat pendampingan. | P0 |
| SYS-32 | Praktik terintegrasi | SRV-01, SRV-02 | Tugas pelatihan dapat terhubung ke toko atau produk nyata dan diverifikasi dosen atau sistem. | P0 |

### 9.2 Requirement pelatihan

| ID | Requirement | Keterkaitan survei | Acceptance criteria | Prioritas |
|---|---|---|---|---|
| TRN-19 | Pendampingan mentor dan umpan balik | SRV-03 | Mentor ditetapkan per program; pertanyaan, jawaban, dan umpan balik tersimpan. | P0 |
| TRN-20 | Tugas pelatihan menghasilkan artefak toko nyata | SRV-02 | Dosen dapat melihat dan menilai artefak; sistem menandai tugas selesai setelah verifikasi. | P0 |
| TRN-21 | Jalur pemasaran digital, keuangan/operasional, dan inovasi produk | SRV-08 | Setiap jalur memiliki materi, praktik, evaluasi, dan indikator penyelesaian. | P0 |
| TRN-22 | Pengingat praktik dan target pascapelatihan | SRV-06 | Pengingat dapat diatur, dibatasi agar tidak spam, dan menaut ke target atau tugas berikutnya. | P0 |
| TRN-23 | Informasi pembiayaan atau pendampingan modal | SRV-09 | Aplikasi menampilkan sumber resmi dan syarat; tidak menjanjikan pinjaman atau menerima keputusan kredit. | P2 |

### 9.3 Requirement nonfungsional

| ID | Requirement | Keterkaitan survei | Kriteria minimum | Prioritas |
|---|---|---|---|---|
| NFR-06 | Aksesibilitas | SRV-10 | Form, kontras, keyboard navigation, dan pesan error mengikuti target WCAG 2.1 AA. | P1 |
| NFR-07 | Mobile-first | SRV-10 | Alur utama dapat digunakan pada lebar layar 360 px ke atas tanpa kehilangan fungsi. | P0 |

## 10. Matriks keterlacakan kebutuhan

| Sumber data | Temuan | Requirement | Prioritas |
|---|---|---|---|
| Pemanfaatan digital dan persepsi adaptasi | 28 sudah online; rata-rata kesulitan adaptasi 3,63 | SRV-01, SRV-10 | P0 |
| Konsistensi pascapelatihan | 12 dari 15 peserta kesulitan tanpa media praktik | SRV-02, SRV-06, SYS-32, TRN-20, TRN-22 | P0 |
| Fitur pendampingan | 16 memilih mentor | SRV-03, SYS-31, TRN-19 | P0 |
| Fitur komunitas | 23 memilih ruang diskusi | SRV-05 | P0 |
| Fitur video | 9 memilih modul video | SRV-04 | P0 |
| Fitur sertifikat | 7 memilih sertifikat digital | SRV-07 | P0 |
| Kendala utama usaha | Pemasaran, keuangan, dan inovasi | SRV-08, TRN-21 | P0 |
| Kendala modal | 17 memilih keterbatasan modal | SRV-09, TRN-23 | P2 |
| Minat aplikasi terintegrasi | Rata-rata 4,03; 22 memberi nilai 4-5 | SRV-01 | P0 |

## 11. Prioritas berdasarkan kekuatan bukti

### P0 - harus masuk pilot

1. Satu akun untuk pelatihan dan penjualan.
2. Komunitas seller karena dipilih oleh mayoritas responden.
3. Mentor atau pendamping untuk menjawab pertanyaan dan menilai praktik.
4. Tugas praktik yang menghasilkan data toko atau produk nyata.
5. Video sebagai salah satu format materi.
6. Pengingat target dan tindak lanjut pascapelatihan.
7. Sertifikat digital yang dapat diverifikasi.
8. Jalur materi pemasaran digital, keuangan/operasional, dan inovasi produk.

### P2 - jangan memperluas scope terlalu cepat

Pembiayaan hanya berupa informasi dan rujukan resmi. Fitur pengajuan pinjaman, scoring kredit, pencairan dana, dan penagihan memerlukan proses risiko, kepatuhan, serta integrasi mitra tersendiri.

## 12. Hubungan dengan requirement dasar

- Requirement dasar transaksi dan pelatihan tetap mengacu pada dokumen **Requirement Dasar dan Benchmark Aplikasi Serupa**.
- Requirement survei memperluas requirement dasar dengan `SYS-31`, `SYS-32`, dan `TRN-19` sampai `TRN-23`.
- Dokumen dasar menetapkan kemampuan minimum sistem; dokumen ini menjelaskan kebutuhan pengguna yang menjadi alasan prioritas tambahan.
- Komunitas seller dinaikkan dari P1 pada dokumen dasar menjadi P0 pada dokumen ini karena dipilih oleh 76,7% responden.

## 13. Batasan dan tindak lanjut validasi

- Sampel 30 responden cukup untuk analisis awal, tetapi belum mewakili seluruh UMKM.
- Komposisi sampel didominasi fashion dan kuliner; kebutuhan sektor jasa dan kriya perlu wawancara tambahan.
- Data merupakan persepsi pengguna, bukan hasil eksperimen terhadap perubahan pendapatan.
- Perlu usability test untuk memastikan alur terintegrasi benar-benar mengurangi perpindahan aplikasi.
- Perlu pilot measurement untuk menguji hubungan pelatihan, praktik, jumlah transaksi, dan omzet.
- Perlu validasi dengan calon mentor mengenai kapasitas, SLA, dan metode penilaian artefak.

## 14. Kesimpulan

1. Pengguna membutuhkan satu aplikasi yang menyatukan belajar, praktik, dan berjualan.
2. Kebutuhan paling kuat adalah komunitas, pendampingan mentor, pengingat target, video, dan sertifikat digital.
3. Pelatihan teori saja belum cukup; tugas harus menghasilkan artefak nyata pada toko.
4. Minat integrasi tinggi, tetapi pengalaman harus tetap sederhana dan mobile-first.
5. Modal adalah kendala utama, tetapi solusi awal sebaiknya berupa literasi dan rujukan, bukan layanan pinjaman.

## 15. Referensi data

- Data primer: *Kuesioner Analisis Kebutuhan Aplikasi Marketplace Berbasis Pelatihan untuk UMKM (Jawaban)*, 30 respons.
- Data diolah secara agregat tanpa menampilkan nama usaha, nomor kontak, atau identitas individu.
