# 📚 Sistem Informasi Perpustakaan Sekolah

Aplikasi manajemen perpustakaan sekolah berbasis web, dibangun dengan **Laravel** — mencakup manajemen anggota, katalog buku, transaksi peminjaman dengan stok otomatis, pencatatan kunjungan, hingga cetak kartu anggota. Dirancang untuk 3 peran pengguna: **Admin**, **Kepala Sekolah**, dan **Siswa**.

---

## ✨ Fitur Utama

### 🧑‍💼 Admin & Kepala Sekolah
- **CRUD Anggota** lengkap (tambah, edit, hapus)
- **Cetak Kartu Anggota** langsung dari sistem (per anggota atau massal)
- **Kelola Buku** — CRUD penuh via Laravel resource controller
- **Kelola Peminjaman** — mencatat transaksi pinjam dengan validasi stok buku otomatis (jumlah pinjam tidak bisa melebihi stok tersedia)
- **Kelola Kunjungan** — pencatatan siapa saja yang berkunjung ke perpustakaan

### 🎓 Siswa
- Melihat katalog buku yang tersedia
- Mengajukan peminjaman buku secara mandiri
- Melihat **riwayat peminjaman** sendiri
- Mencatat kunjungan pribadi ke perpustakaan

### ⚙️ Logika Bisnis Otomatis
- **ID transaksi auto-generate** dengan format berurutan (contoh: `PIJ001`, `PIJ002`, dst) lewat trait `IdGenerator` yang reusable di berbagai modul
- **Tanggal pengembalian otomatis** dihitung +7 hari dari tanggal pinjam
- **Validasi stok real-time** — buku dengan stok 0 tidak muncul di form peminjaman
- **Role-based access** — endpoint admin (seperti input peminjaman) hanya bisa diakses oleh sesi dengan role `admin` atau `kepala_sekolah`

---

## 🗄️ Struktur Data

| Model | Fungsi |
|---|---|
| `Anggota` | Data anggota perpustakaan |
| `Siswa` | Data siswa (terhubung ke Anggota) |
| `Admin`, `KepalaSekolah` | Akun pengelola sistem |
| `Buku` | Katalog buku & stok |
| `Peminjaman` + `DetailPinjam` | Transaksi peminjaman & detail item yang dipinjam |
| `Kunjungan` | Log kunjungan ke perpustakaan |

Relasi `Peminjaman::with('anggota.siswa', 'buku', 'detail')` menunjukkan desain data yang saling terhubung antar entitas — anggota, siswa, buku, dan detail transaksi diambil dalam satu query eager-loaded untuk efisiensi.

---

## 🛠️ Tech Stack

| Layer | Tools |
|---|---|
| Backend | Laravel (PHP) |
| Database | MySQL |
| Autentikasi | Session-based custom role (`admin`, `kepala_sekolah`, `siswa`) |
| Cetak dokumen | Kartu anggota (print-ready view) |

---

## 🚀 Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate

php artisan migrate

php artisan serve
```

---

## 💡 Potensi Pengembangan

- Tambahkan **notifikasi jatuh tempo** (denda/reminder otomatis saat lewat 7 hari)
- **Laporan/rekap** peminjaman & kunjungan dalam bentuk PDF atau Excel
- **Barcode/QR Code** pada kartu anggota untuk mempercepat proses peminjaman
- Migrasi autentikasi dari session role manual ke **Laravel Guard/Middleware** bawaan untuk keamanan lebih baik
- API terpisah agar bisa diakses dari aplikasi mobile perpustakaan

---

*Dibangun sebagai studi kasus sistem informasi sekolah — menunjukkan kemampuan merancang relasi data antar-entitas, business logic otomatis (stok & jatuh tempo), dan role-based workflow dengan Laravel.*
