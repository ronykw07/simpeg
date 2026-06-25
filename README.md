# SIMPEG - Sistem Informasi Manajemen Pegawai Terpadu

Sistem manajemen kepegawaian berbasis PHP Native yang dirancang untuk menangani kebutuhan administrasi Tendik dan Dosen, mulai dari karir, cuti, hingga integrasi kegiatan mahasiswa.

## 🚀 Fitur Utama

- **Manajemen Pegawai:** Pengelolaan data Tendik dan Dosen.
- **Karir Dosen:** Pengajuan Jabatan Fungsional (Jafung) dan Sertifikasi.
- **Cuti Online:** Alur pengajuan dan persetujuan cuti dengan *Workflow Builder*.
- **Sarpras:** Sistem komplain kerusakan dan pemeliharaan sarana prasarana.
- **Kemahasiswaan:** Tracking proposal kegiatan unit mahasiswa (BEM/UKM).
- **Dynamic RBAC:** Kontrol akses berbasis Role, Role Tambahan, dan Jabatan Struktural.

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
   http://localhost/simpeg/public
   ```

## Login Default

```text
Email: admin@example.com
Password: admin123
```

Segera ubah password setelah login.

## Catatan Kaiadmin
Folder `public/assets/kaiadmin/` sudah dipakai oleh layout admin. Akses aplikasi lewat `public/` agar CSS, JS, dan asset Kaiadmin termuat benar.

## 🛠 Modul Pengaturan (Settings)
Sistem ini memiliki modul pengaturan tingkat lanjut untuk fleksibilitas bisnis. Berikut adalah penjelasan fungsi dan langkah operasionalnya:

### 1. Role Permission Builder
Memetakan akses (*Permission*) ke peran pengguna (*Role*).
- **Langkah:** Pilih Role (misal: Admin Kepegawaian) -> Pilih Modul (misal: Cuti) -> Centang aksi yang diizinkan (View, Create, Approve) -> Simpan.
- **Tujuan:** Menentukan standar akses dasar untuk setiap kelompok pengguna (Tendik, Dosen, Admin).

### 2. Permission Jabatan
Memberikan hak akses otomatis berdasarkan jabatan struktural yang sedang dijabat.
- **Langkah:** Pilih Jabatan (misal: Dekan) -> Pilih Permission khusus (misal: `cuti.approve`) -> Simpan.
- **Tujuan:** Memungkinkan dosen yang menjabat struktural memiliki akses verifikasi tanpa perlu mengubah Role utamanya sebagai Dosen.

### 3. User Additional Roles
Memberikan peran tambahan secara spesifik kepada user tertentu.
- **Langkah:** Cari User spesifik -> Klik "Tambah Role" -> Pilih role tambahan (misal: Dosen diberikan role tambahan Admin Sarpras) -> Simpan.
- **Tujuan:** Menangani kasus unik di mana seorang pegawai memiliki tugas khusus di luar deskripsi role utamanya.

### 4. Approval Workflow Builder
Mengatur alur persetujuan cuti dan proposal secara dinamis.
- **Langkah:** Pilih Tipe Workflow (Cuti/Proposal) -> Tambah Langkah (*Step*) -> Tentukan pihak yang menyetujui di tiap tingkatan (berdasarkan Jabatan Struktural) -> Atur urutan alur -> Simpan.
- **Tujuan:** Menyesuaikan alur birokrasi kampus (misal: Kaprodi -> Dekan -> SDM) tanpa mengubah kode program.

### 5. Setting Notifikasi Jafung
Konfigurasi pengingat otomatis untuk kenaikan pangkat dosen.
- **Langkah:** Tentukan parameter pemicu (misal: Berdasarkan masa kerja atau pencapaian Angka Kredit) -> Atur durasi pengingat (misal: 3 bulan sebelum target) -> Aktifkan status.
- **Tujuan:** Membantu Biro Kepegawaian memantau dan mengingatkan dosen untuk segera mengurus kenaikan Jabatan Fungsional.

## 🔐 Logika Hak Akses Dinamis
Hak akses pengguna dalam sistem ini dihitung secara kumulatif:

```text
Hak Akses = (Role Utama) + (Role Tambahan) + (Permission Jabatan Struktural)
```

Contoh:
Dosen yang memiliki jabatan struktural Kepala Biro Kemahasiswaan akan otomatis mendapat akses proposal mahasiswa jika jabatan tersebut diberi permission proposal.
