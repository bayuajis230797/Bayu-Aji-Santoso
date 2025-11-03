# Update Password ke MD5

Sistem sekarang menggunakan **MD5** untuk password, bukan bcrypt lagi.

## Untuk Database Baru

Jika Anda membuat database baru dengan `schema.sql`, password sudah otomatis dalam format MD5:
- Username: `admin`
- Password: `admin123`
- MD5 Hash: `0192023a7bbd73250516f069df18b500`

## Untuk Database Existing

Jika Anda sudah punya database dengan user yang menggunakan bcrypt, jalankan script SQL ini:

```sql
UPDATE users 
SET password = '0192023a7bbd73250516f069df18b500' 
WHERE username = 'admin';
```

Atau jalankan file: `database/update_password_to_md5.sql`

## Test Login

1. Buka: http://localhost/pr/login.php
2. Username: `admin`
3. Password: `admin123`
4. Harus bisa login sekarang!

## Catatan

- Semua password baru akan otomatis di-hash dengan MD5
- Pastikan user di database menggunakan format MD5 (32 karakter hex)
- MD5 dari "admin123" = `0192023a7bbd73250516f069df18b500`

## Generate MD5 Password Baru

Jika perlu membuat password baru, gunakan:
```php
echo md5('password_anda');
```

Atau online: https://www.md5hashgenerator.com/



