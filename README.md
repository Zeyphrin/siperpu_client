# SiPerpu Client

SiPerpu Client adalah antarmuka web untuk anggota perpustakaan yang terintegrasi dengan sistem pusat. Aplikasi ini memungkinkan anggota untuk menelusuri katalog, melakukan reservasi buku, dan memantau riwayat peminjaman secara real-time.

## 🚀 Fitur Utama
- **Katalog Buku**: Menampilkan daftar buku dengan pencarian yang mudah.
- **Reservasi Online**: Memungkinkan anggota melakukan reservasi buku secara mandiri.
- **Dashboard Anggota**: Pantau status peminjaman, reservasi, dan denda keterlambatan.
- **Integrasi Database**: Sinkronisasi data yang akurat dengan panel admin pusat.

## 🛠 Teknologi yang Digunakan
- **Backend**: PHP 8.2 (Native)
- **Database**: MySQL
- **Frontend**: Bootstrap 5.3 & Bootstrap Icons
- **Server**: Apache

## 📂 Struktur Folder
```text
/
├── assets/          # CSS dan file pendukung
├── auth/            # Halaman Login & Register
├── config/          # Konfigurasi koneksi database
├── includes/        # Komponen header, footer, & navbar
├── pages/           # Halaman Katalog, Reservasi, Profil, & Riwayat
└── index.php        # Halaman utama
