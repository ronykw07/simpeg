# ROLE & PERMISSION

## Konsep

Hak akses user berasal dari gabungan:

1. Role utama user
2. Role tambahan user
3. Permission jabatan struktural aktif

## Menu

- `/role-permissions`
- `/jabatan-permissions`
- `/user-additional-roles`

## Contoh

Dosen + Kepala Biro Kemahasiswaan:

- role utama: dosen
- jabatan struktural aktif: Kepala Biro Kemahasiswaan
- permission jabatan: proposal.view, proposal.verify, proposal.approve

Maka dosen tersebut dapat mengelola proposal mahasiswa.
