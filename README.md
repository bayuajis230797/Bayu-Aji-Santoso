# Sistem Iuran Perumahan Digital

Aplikasi web full-stack **PHP Native** untuk mengelola iuran, kas, arsip surat, dan komunikasi antar warga di lingkungan perumahan (RT/RW).

## 🛠️ Teknologi

- **Backend**: PHP Native (tanpa framework)
- **Frontend**: PHP + HTML + TailwindCSS (via CDN)
- **Database**: MySQL
- **Server**: XAMPP / Apache

## 📁 Struktur Proyek

```
/pr
├── backend/
│   ├── config/         # Konfigurasi database, auth
│   ├── controllers/     # API endpoints (opsional, untuk AJAX)
│   ├── models/          # Model database
│   └── uploads/         # File uploads
├── includes/            # Header, Sidebar, Navbar, Footer
├── super-admin/         # Halaman Super Admin
├── rt/                  # Halaman Ketua RT
├── petugas/             # Halaman Petugas Iuran
├── warga/               # Halaman Warga
├── login.php            # Halaman login
├── logout.php           # Logout handler
├── index.php            # Redirect berdasarkan role
└── database/
    └── schema.sql       # Struktur database
```

## 🚀 Instalasi

### 1. Database Setup

1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
2. Import file `database/schema.sql`
3. Database `iuran_perumahan` akan dibuat otomatis

### 2. Setup Project

1. Pastikan folder `pr` ada di `C:\xampp\htdocs\pr`
2. Edit `backend/config/db.php` jika kredensial database berbeda
3. Pastikan folder uploads writable:
   - `backend/uploads/bukti_transfer`
   - `backend/uploads/arsip_surat`
   - `backend/uploads/undangan`

### 3. Akses Aplikasi

1. Buka browser: **http://localhost/pr/login.php**
2. Login dengan:
   - **Username**: `admin`
   - **Password**: `admin123`

## 👥 Role Pengguna

### Super Admin
- Mengelola semua user dan RT
- Akses laporan global
- Pengaturan sistem

### Ketua RT
- Mengelola warga di RT-nya
- Membuat tagihan
- Memverifikasi pembayaran
- Kelola kas RT
- Upload arsip surat
- Buat undangan

### Petugas Iuran
- Mencatat pembayaran tunai/transfer
- Memverifikasi pembayaran
- Kelola kas RT
- Laporan iuran

### Warga
- Melihat tagihan
- Upload bukti transfer
- Request bayar tunai
- Lihat kas RT (jika diizinkan)
- Lihat surat publik
- Lihat dan konfirmasi undangan

## 🔐 Default Login

- **Username**: `admin`
- **Password**: `admin123`
- **Role**: `super_admin`

## 📋 Fitur Utama

### Super Admin
✅ Dashboard dengan statistik global
✅ Manajemen User (CRUD lengkap)
✅ Data RT (CRUD lengkap)
✅ Kas Global (view semua RT)
✅ Pengaturan sistem (visibilitas kas untuk warga)

### Ketua RT
✅ Dashboard dengan statistik RT
✅ Data Warga (CRUD)
✅ Tagihan (CRUD)
✅ Pembayaran (view & verifikasi)
✅ Kas RT (CRUD transaksi)
✅ Arsip Surat (upload & kelola)
✅ Undangan (buat & kelola)

### Petugas Iuran
✅ Dashboard
✅ Tagihan (CRUD)
✅ Pembayaran (view & verifikasi)
✅ Kas RT (CRUD transaksi)

### Warga
✅ Dashboard dengan tagihan & undangan baru
✅ Tagihan Saya (view)
✅ Pembayaran (buat dengan upload bukti)
✅ Kas RT (view jika diizinkan)
✅ Surat Publik (view & download)
✅ Undangan Saya (view & konfirmasi hadir)

## 💾 Database Schema

Tabel utama:
- `users` - Data pengguna
- `rt` - Data RT
- `tagihan` - Tagihan iuran
- `pembayaran` - Data pembayaran
- `transaksi_kas` - Transaksi kas RT
- `arsip_surat` - Arsip surat
- `undangan` - Undangan acara
- `penerima_undangan` - Daftar penerima
- `setting` - Pengaturan sistem

## 📝 Catatan

- Pastikan PHP session diaktifkan
- Upload folder harus writable
- File upload maksimal 5MB
- Format file: JPG, PNG, PDF, DOC, DOCX

## 🐛 Troubleshooting

### Error Koneksi Database
- Pastikan MySQL service berjalan
- Cek kredensial di `backend/config/db.php`

### File Upload Gagal
- Cek permission folder `backend/uploads`
- Cek `upload_max_filesize` di php.ini

### Session Error
- Pastikan session folder writable
- Cek `session.save_path` di php.ini

## 📄 License

MIT License

## 👨‍💻 Developer

Dibangun dengan PHP Native untuk sistem manajemen iuran perumahan digital.
