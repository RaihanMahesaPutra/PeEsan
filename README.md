# 🎮 Dokumentasi Database Rental Game Console

Dokumentasi ini merepresentasikan struktur database yang digunakan dalam file `database.dbml`. Database ini terdiri dari 8 tabel yang saling berelasi untuk menangani manajemen pengguna, inventaris, transaksi sewa, dan pembayaran.

## 🗺️ Skema Relasi (ERD)

Diagram berikut digenerate berdasarkan struktur tabel yang telah didefinisikan:

```mermaid
erDiagram
    users ||--o{ penyewaan : "penyewa_id"
    users ||--o{ pembayaran : "verified_by (admin)"
    platform ||--o{ barang : "platform_id"
    kategori ||--o{ barang : "kategori_id"
    barang ||--o{ inventaris : "jenis_id"
    barang ||--o{ gambar_barang : "jenis_id"
    inventaris ||--o{ penyewaan : "inventaris_id"
    penyewaan ||--o{ pembayaran : "transaksi_id"

    users {
        int id_users PK
        string email
        enum role
    }
    barang {
        int id_barang PK
        string nama_jenis
        decimal harga_sewa_per_hari
    }
    penyewaan {
        int id_transaksi PK
        date tanggal_mulai
        date tanggal_selesai
        enum status_transaksi
    }
