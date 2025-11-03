# Panduan Instalasi Sistem Iuran Perumahan Digital

## Persyaratan

1. **XAMPP** (atau Apache + PHP + MySQL terpisah)
   - PHP 7.4 atau lebih tinggi
   - MySQL 5.7 atau lebih tinggi
   - Apache Web Server

2. **Node.js** dan **npm**
   - Node.js 16.x atau lebih tinggi
   - npm 7.x atau lebih tinggi

## Langkah Instalasi

### 1. Setup Database

1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)

2. Import database:
   - Klik tab **Import**
   - Pilih file `database/schema.sql`
   - Klik **Go** untuk import

3. Database `iuran_perumahan` akan dibuat otomatis dengan:
   - Semua tabel yang diperlukan
   - User default: `admin` / `admin123` (super_admin)

### 2. Setup Backend

1. Copy folder `backend` ke `C:\xampp\htdocs\pr\backend`

2. Atau jika sudah di lokasi yang benar, pastikan struktur folder:
   ```
   C:\xampp\htdocs\pr\
   ├── backend\
   │   ├── config\
   │   ├── controllers\
   │   ├── models\
   │   └── uploads\
   ```

3. Edit `backend/config/db.php` jika kredensial database berbeda:
   ```php
   private static $host = "localhost";
   private static $db_name = "iuran_perumahan";
   private static $username = "root";      // Sesuaikan
   private static $password = "";         // Sesuaikan
   ```

4. Pastikan folder uploads bisa diakses dan writable:
   - `backend/uploads/bukti_transfer`
   - `backend/uploads/arsip_surat`
   - `backend/uploads/undangan`

   **Windows**: Klik kanan folder → Properties → Security → Edit → Add → Everyone → Allow Full Control

### 3. Setup Frontend

1. Buka terminal/command prompt

2. Masuk ke folder frontend:
   ```bash
   cd C:\xampp\htdocs\pr\frontend
   ```

3. Install dependencies:
   ```bash
   npm install
   ```
   Tunggu sampai selesai (beberapa menit)

4. Edit `frontend/vite.config.js` jika path berbeda:
   ```js
   proxy: {
     '/api': {
       target: 'http://localhost',
       changeOrigin: true,
       rewrite: (path) => path.replace(/^\/api/, '/pr/backend')
     }
   }
   ```

5. Jalankan development server:
   ```bash
   npm run dev
   ```

6. Server akan berjalan di: `http://localhost:3000`

### 4. Verifikasi Instalasi

1. **Test Database**:
   - Buka http://localhost/phpmyadmin
   - Pastikan database `iuran_perumahan` ada
   - Cek tabel `users` ada user `admin`

2. **Test Backend API**:
   - Buka browser: http://localhost/pr/backend/index.php?controller=auth&action=check
   - Seharusnya muncul JSON response

3. **Test Frontend**:
   - Buka http://localhost:3000
   - Seharusnya muncul halaman login

## Login Pertama Kali

1. Buka http://localhost:3000

2. Login dengan:
   - **Username**: `admin`
   - **Password**: `admin123`
   - **Role**: Super Admin

3. Setelah login, Anda akan diarahkan ke dashboard sesuai role

## Membuat User Baru

### Via Database (Manual)

1. Buka phpMyAdmin
2. Masuk ke tabel `users`
3. Insert user baru dengan password yang sudah di-hash menggunakan bcrypt

### Via Aplikasi (Setelah Login)

1. Login sebagai Super Admin
2. Masuk ke menu "Manajemen User"
3. Klik "Tambah User"
4. Isi form dan simpan

## Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL service berjalan di XAMPP
- Cek kredensial database di `backend/config/db.php`
- Pastikan database `iuran_perumahan` sudah dibuat

### Error: "Controller not found"
- Pastikan file controller ada di `backend/controllers/`
- Cek URL path: `/pr/backend/index.php?controller=nama_controller`

### Error: CORS
- Pastikan `backend/config/cors.php` di-include di semua controller
- Cek browser console untuk error detail

### File Upload Gagal
- Cek permission folder `backend/uploads`
- Pastikan folder ada dan writable
- Cek `upload_max_filesize` di `php.ini` (minimal 5MB)

### Frontend tidak connect ke backend
- Cek proxy di `vite.config.js`
- Pastikan path sesuai dengan struktur folder
- Cek network tab di browser dev tools

### Port 3000 sudah digunakan
- Edit `frontend/vite.config.js`:
  ```js
  server: {
    port: 3001,  // Ganti port
  }
  ```

## Build untuk Production

1. Build frontend:
   ```bash
   cd frontend
   npm run build
   ```

2. Output akan di folder `frontend/dist`

3. Deploy folder `dist` ke web server (Apache/Nginx)

4. Pastikan backend juga di-deploy di server yang sama atau setup CORS untuk domain berbeda

## Konfigurasi Apache (Opsional)

Jika ingin menggunakan subdomain atau path khusus, tambahkan di `httpd.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/pr/backend"
    ServerName api.localhost
    
    <Directory "C:/xampp/htdocs/pr/backend">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Support

Jika ada masalah, cek:
1. Error log di browser console (F12)
2. PHP error log di XAMPP
3. MySQL error log
4. Pastikan semua persyaratan terpenuhi



