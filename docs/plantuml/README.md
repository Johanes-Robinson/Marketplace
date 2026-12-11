# PlantUML Use Case Binusian Market

Kumpulan diagram ini memakai empat aktor: **Visitor, Buyer, Seller, dan
Lecturer**. Diagram tidak memakai package atau panel, tidak memakai
stereotype status implementasi, dan hanya memakai relasi `<<include>>` atau
`<<extend>>` antarusecase.

## Daftar diagram

| Berkas | Cakupan |
|---|---|
| `00-overview.puml` | Peta use case utama lintas modul |
| `01-auth-account.puml` | Registrasi, autentikasi, profil, akun, dan notifikasi |
| `02-customer-marketplace.puml` | Katalog, keranjang, checkout, dan pembayaran pembeli |
| `03-seller-store.puml` | Dashboard seller, onboarding toko, produk, pembayaran, dan target |
| `04-training-certification.puml` | Pelatihan, absensi, progres, dan sertifikasi |
| `05-communication-discussion.puml` | Chat, ruang diskusi UMKM, dan notifikasi |
| `06-target-requirements.puml` | Peta use case lengkap untuk empat aktor |
| `07-class-diagram.puml` | Class diagram aplikasi dan domain model |

## Aktor

- Visitor
- Buyer
- Seller
- Lecturer

## Cara render

Dengan PlantUML CLI:

```text
plantuml -tsvg docs/plantuml/*.puml
```

Atau render satu diagram:

```text
plantuml -tsvg docs/plantuml/00-overview.puml
```

PlantUML juga dapat membuka folder `docs/plantuml` melalui ekstensi PlantUML
di VS Code.

## Class Diagram

`07-class-diagram.puml` memuat satu class diagram untuk seluruh aplikasi:

- Controller autentikasi, profil, marketplace, seller, pelatihan, dan
  komunikasi.
- Form request, middleware, support/service, event, notification, provider,
  dan view component.
- Seluruh model Eloquent beserta atribut utama, relasi, dan multiplicity.
- Package yang memisahkan controller, lapisan pendukung, dan domain model.

Output siap pakai:

- [`07-class-diagram.svg`](07-class-diagram.svg)
- [`07-class-diagram.png`](07-class-diagram.png)

## Ringkasan relasi

| Diagram | Use case | Include | Extend |
|---|---:|---:|---:|
| Overview | 35 | 19 | 2 |
| Auth dan akun | 24 | 10 | 7 |
| Buyer | 28 | 14 | 4 |
| Seller | 31 | 21 | 5 |
| Pelatihan | 30 | 20 | 4 |
| Komunikasi | 21 | 14 | 3 |
| Requirement lengkap | 43 | 28 | 6 |

## Output Visual Paradigm

Versi SVG, XMI UML 2.1, dan proyek Visual Paradigm tersedia di
[`docs/visual-paradigm`](../visual-paradigm/README.md).

## Catatan pemetaan

1. Katalog dapat dilihat oleh Visitor dan Buyer.
2. Checkout sudah mendukung beberapa seller dan validasi stok menggunakan
   transaksi database, tetapi snapshot alamat dan item belum disimpan.
3. Pembayaran memakai QRIS manual dengan bukti unggahan dan persetujuan seller.
4. Sertifikasi dihitung dari 10 sesi pelatihan berstatus hadir dan sudah
   ditutup oleh dosen. Hierarki program-modul-materi masih berupa target.
5. Chat dibatasi pada pasangan pembeli-seller dan seller-dosen.
6. Diagram lengkap tetap dibatasi pada empat aktor yang diminta.
