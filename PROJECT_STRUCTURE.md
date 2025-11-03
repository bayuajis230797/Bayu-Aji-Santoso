# Struktur Proyek Sistem Iuran Perumahan Digital

## 📂 Backend (PHP Native)

```
backend/
├── config/
│   ├── db.php          # Koneksi database
│   ├── cors.php        # CORS headers
│   └── auth.php        # Authentication helpers
├── controllers/
│   ├── auth.php        # Login, logout, check session
│   ├── users.php       # CRUD users
│   ├── rt.php          # CRUD RT
│   ├── tagihan.php     # CRUD tagihan
│   ├── pembayaran.php  # CRUD pembayaran + verifikasi
│   ├── kas.php         # CRUD kas + saldo + laporan
│   ├── surat.php       # CRUD arsip surat
│   ├── undangan.php    # CRUD undangan + status hadir
│   ├── upload.php      # Upload file
│   └── setting.php     # Pengaturan sistem
├── models/
│   ├── users_model.php
│   ├── rt_model.php
│   ├── tagihan_model.php
│   ├── pembayaran_model.php
│   ├── kas_model.php
│   ├── surat_model.php
│   ├── undangan_model.php
│   └── setting_model.php
├── uploads/
│   ├── bukti_transfer/ # Bukti pembayaran transfer
│   ├── arsip_surat/    # File surat masuk/keluar
│   └── undangan/       # File undangan
└── index.php           # Main router
```

## 📂 Frontend (React + TailwindCSS)

```
frontend/
├── src/
│   ├── components/
│   │   ├── Sidebar.jsx        # Sidebar navigation
│   │   ├── Navbar.jsx         # Top navbar
│   │   ├── CardStatistik.jsx  # Statistik card
│   │   ├── Modal.jsx          # Reusable modal
│   │   └── Table.jsx          # Reusable table
│   ├── contexts/
│   │   └── AuthContext.jsx    # Auth state management
│   ├── pages/
│   │   ├── Login.jsx          # Halaman login
│   │   ├── DashboardSuperAdmin.jsx
│   │   ├── DashboardRT.jsx
│   │   ├── DashboardPetugas.jsx
│   │   ├── DashboardWarga.jsx
│   │   ├── TagihanPage.jsx    # CRUD tagihan
│   │   └── PembayaranPage.jsx # CRUD pembayaran
│   ├── services/
│   │   └── api.js             # API service wrapper
│   ├── App.jsx                # Main app + routing
│   ├── main.jsx               # Entry point
│   └── index.css              # TailwindCSS imports
├── public/
├── package.json
├── vite.config.js            # Vite config + proxy
├── tailwind.config.js
└── postcss.config.js
```

## 📂 Database

```
database/
└── schema.sql                 # SQL schema lengkap
```

## 🔑 Fitur Utama

### ✅ Sudah Dibangun

1. **Authentication & Authorization**
   - Login multi-role
   - Session management
   - Role-based access control

2. **Dashboard**
   - Dashboard berbeda untuk setiap role
   - Statistik real-time

3. **Tagihan**
   - CRUD lengkap
   - Filter berdasarkan RT/user
   - Status tracking

4. **Pembayaran**
   - Buat pembayaran (transfer/tunai)
   - Upload bukti transfer
   - Verifikasi pembayaran
   - Status tracking

5. **File Upload**
   - Upload bukti transfer
   - Validasi file type & size

6. **Komponen Reusable**
   - Modal
   - Table dengan sorting/filter
   - Card statistik

### 🚧 Bisa Ditambahkan (Mengikuti Pola yang Sama)

1. **Kas RT** - Halaman CRUD kas (saldo otomatis)
2. **Arsip Surat** - Upload & kelola surat
3. **Undangan** - Buat & kelola undangan
4. **Manajemen User** - CRUD users (Super Admin)
5. **Data RT** - CRUD RT (Super Admin)

## 🎯 Cara Menambah Halaman Baru

### Contoh: Halaman Kas RT

1. **Frontend**:
   - Buat `frontend/src/pages/KasPage.jsx` (ikuti pola `TagihanPage.jsx`)
   - Import di `App.jsx`
   - Tambah route di `App.jsx`
   - Tambah menu di `Sidebar.jsx`

2. **Backend**:
   - Controller sudah ada: `backend/controllers/kas.php`
   - Model sudah ada: `backend/models/kas_model.php`
   - API endpoints sudah siap digunakan

3. **Test**:
   - Test CRUD operations
   - Test permissions per role

## 📝 Catatan

- Semua halaman menggunakan komponen reusable (Modal, Table)
- API service sudah terpusat di `services/api.js`
- Styling menggunakan TailwindCSS
- Bahasa Indonesia di seluruh aplikasi
- Responsive design (mobile-friendly)

## 🔄 Workflow Development

1. Buat/update Model di `backend/models/`
2. Buat/update Controller di `backend/controllers/`
3. Test API endpoint (Postman/curl)
4. Buat halaman React di `frontend/src/pages/`
5. Tambah route di `App.jsx`
6. Test fitur end-to-end



