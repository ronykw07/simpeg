# Sistem Terpadu PHP Native

Starter project PHP Native untuk:

- Sistem Kepegawaian Tendik dan Dosen
- Karir Dosen dan Jabatan Fungsional
- Sertifikasi/Pelatihan Dosen
- Pengajuan dan Approval Cuti
- Komplain Sarpras
- Tracking Proposal Unit Mahasiswa
- Role, Permission, dan Hak Akses Jabatan Struktural

## Instalasi Cepat

1. Buat database MySQL:
   ```sql
   CREATE DATABASE db_sistem_terpadu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import:
   ```text
   database/schema.sql
   database/seed.sql
   ```

3. Ubah konfigurasi:
   ```text
   app/config/database.php
   ```

4. Akses:
   ```text
   http://localhost/sistem-terpadu-php-native/public
   ```

## Login Default

```text
Email: admin@example.com
Password: admin123
```

Segera ubah password setelah login.

## Catatan Kai Admin

Folder `public/assets/kaiadmin/` disiapkan sebagai tempat template Kai Admin.
Silakan copy asset Kai Admin asli ke folder tersebut. Starter ini tetap bisa berjalan dengan CSS fallback.
