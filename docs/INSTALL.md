# INSTALL

## Localhost XAMPP/Laragon

1. Copy folder project ke `htdocs` atau `www`.
2. Buat database `db_sistem_terpadu`.
3. Import `database/schema.sql`.
4. Import `database/seed.sql`.
5. Edit `app/config/database.php`.
6. Buka `public/index.php`.

## Shared Hosting

1. Upload folder project.
2. Arahkan document root ke folder `public`.
3. Jika tidak bisa, pindahkan isi folder `public` ke `public_html`, lalu sesuaikan path di `public/index.php`.
4. Import database.
5. Pastikan folder `public/uploads` writable.
