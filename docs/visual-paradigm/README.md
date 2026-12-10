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

[`Binusian-Market-Activity-Purchase.vpp`](Binusian-Market-Activity-Purchase.vpp)

Project terpisah tersebut berisi activity diagram native untuk alur pembelian
produk end-to-end: pembeli memilih produk, checkout, sistem memvalidasi stok
dan membuat pesanan, pembeli mengunggah bukti pembayaran, lalu seller
meninjau dan menyetujui atau menolak bukti tersebut.

Diagram mencakup:

- Alur utama pembelian produk
- Percabangan keranjang kosong
- Percabangan stok tidak mencukupi
- Perulangan setelah pembeli menyesuaikan keranjang
- Percabangan bukti pembayaran ditolak dan diunggah ulang
- Aksi untuk Pembeli, Sistem, dan Seller

## Cara membuka

1. Buka Visual Paradigm.
2. Pilih **File > Open Project**.
3. Pilih salah satu project:
   - `Binusian-Market-Use-Cases.vpp` untuk use case.
   - `Binusian-Market-Activity-Purchase.vpp` untuk activity diagram.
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
