# Output Visual Paradigm

File utama:

[`Binusian-Market-Use-Cases.vpp`](Binusian-Market-Use-Cases.vpp)

File tersebut merupakan proyek Visual Paradigm native berisi tujuh canvas
use case, satu canvas untuk setiap file PlantUML:

1. `00-overview`
2. `01-auth-account`
3. `02-customer-marketplace`
4. `03-seller-store`
5. `04-training-certification`
6. `05-communication-discussion`
7. `06-target-requirements`

## Activity Diagram

[`Binusian-Market-Activity-Diagrams.vpp`](Binusian-Market-Activity-Diagrams.vpp)

Project tersebut berisi enam activity diagram native untuk alur terpenting
aplikasi:

1. Akun dan Akses
2. Pembelian Produk
3. Operasional Seller
4. Pelatihan dan Sertifikasi
5. Chat dan Diskusi
6. Target Harian dan Notifikasi

Setiap activity diagram memiliki start node, action Pembeli/Seller/Dosen/
Sistem, decision node, guard `Ya`/`Tidak`, control flow, dan final node yang
dapat diedit langsung.

## Class Diagram

[`Binusian-Market-Class-Diagram.vpp`](Binusian-Market-Class-Diagram.vpp)

Project class diagram aplikasi berisi lima canvas yang dipisahkan per modul
agar relasi lebih mudah dibaca:

1. **Application Architecture** — peta dependency seluruh lapisan aplikasi.
2. **Authentication and Profile** — autentikasi, profil, request, middleware,
   notification, dan model akun.
3. **Marketplace and Seller** — katalog, keranjang, transaksi, toko, produk,
   pembayaran, dan target seller.
4. **Training and Communication** — pelatihan, sertifikasi, chat, diskusi,
   support class, dan event.
5. **Domain Model** — 18 kelas Eloquent dengan atribut lengkap, penanda
   `PK`/`FK`, relasi, dan multiplicity.

18 kelas domain tersebut adalah:

- `User`, `Buyer`, `Seller`, `Lecturer`, dan `LectureMaster`
- `Shop`, `Product_Catalog`, `Product_Supply`, `Cart`, dan `Transaction`
- `Training` dan `Register`
- `Conversation` dan `Message`
- `DiscussionRoom`, `DiscussionRoomMember`, dan `DiscussionMessage`
- `SellerDailyTarget`

Setiap kelas model menampilkan atribut utama, penanda `PK`/`FK`, relasi
antarkelas, multiplicity, serta stereotype `Eloquent Model`. Warna kotak
membedakan controller, request, middleware, support, event, notification,
model, dan domain bisnis.

## Cara membuka

1. Buka Visual Paradigm.
2. Pilih **File > Open Project**.
3. Pilih salah satu project:
   - `Binusian-Market-Use-Cases.vpp` untuk use case.
   - `Binusian-Market-Activity-Diagrams.vpp` untuk enam activity diagram utama.
   - `Binusian-Market-Class-Diagram.vpp` untuk class diagram aplikasi.
4. Buka salah satu diagram melalui **Diagram Tree**.

Pada project use case, semua aktor, use case, asosiasi, include, dan extend
merupakan elemen UML native yang dapat diedit di Visual Paradigm.

Posisi elemen dan jalur relasi diambil dari layout PlantUML. Auto-layout
Visual Paradigm tidak dijalankan, sehingga susunan tidak berubah.

Activity diagram juga terdiri dari action, decision node, control flow, start,
dan final node native sehingga setiap langkah dan percabangan dapat diedit.

## Cakupan Use Case

- 4 aktor: Visitor, Buyer, Seller, Lecturer
- 7 canvas diagram use case
- 212 use case lintas diagram
- 126 relasi include
- 31 relasi extend
- 161 asosiasi aktor-use case
- 0 package/panel
- 0 relasi dependency tambahan
- Label `include` dan `extend` tampil pada setiap konektor terkait
- Asosiasi aktor-use case tidak diberi label
