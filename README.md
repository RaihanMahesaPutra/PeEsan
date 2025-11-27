# 📚 Dokumentasi Database: Sistem Rental Game Konsol

Dokumentasi ini mencakup rincian teknis untuk 8 tabel utama yang digunakan dalam sistem manajemen rental konsol game. Database ini dirancang untuk menangani pengguna, inventaris aset, transaksi penyewaan, serta pencatatan pembayaran dan denda.

## 🗺️ Entity Relationship Diagram (ERD)

Berikut adalah gambaran relasi antar tabel dalam database ini:

```mermaid
erDiagram
    USERS ||--o{ PENYEWAAN : "menyewa"
    USERS ||--o{ PEMBAYARAN : "memverifikasi (admin)"
    PLATFORM ||--o{ BARANG : "memiliki"
    KATEGORI ||--o{ BARANG : "memiliki"
    BARANG ||--o{ INVENTARIS : "detail unit fisik"
    BARANG ||--o{ GAMBAR_BARANG : "memiliki gambar"
    INVENTARIS ||--o{ PENYEWAAN : "disewa dalam transaksi"
    PENYEWAAN ||--o{ PEMBAYARAN : "memiliki tagihan"

    USERS {
        int id_users PK
        string email
        enum role
    }
    BARANG {
        int id_barang PK
        string nama_jenis
        decimal harga_sewa
    }
    PENYEWAAN {
        int id_transaksi PK
        date tanggal_mulai
        date tanggal_selesai
    }
