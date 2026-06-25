<?php

class DosenModel extends CrudModel
{
    protected string $table = 'pegawai';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'user_id', 'tipe_pegawai', 'nip', 'nidn', 'nama', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'email', 'no_hp', 'alamat', 'unit_kerja_id', 'jabatan_struktural_id',
        'jabatan_fungsional_id', 'status_kepegawaian'
    ];
    protected array $nullable = [
        'user_id', 'nip', 'nidn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'email', 'no_hp', 'alamat', 'unit_kerja_id', 'jabatan_struktural_id', 'jabatan_fungsional_id'
    ];

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT pg.*, uk.nama_unit, js.nama_jabatan AS jabatan_struktural,
                   jf.nama_jabatan AS jabatan_fungsional, jf.urutan AS jafung_urutan,
                   jf.angka_kredit_min AS jafung_ak_min, jf.angka_kredit_max AS jafung_ak_max,
                   jf.keterangan AS jafung_keterangan
            FROM pegawai pg
            LEFT JOIN unit_kerja uk ON uk.id = pg.unit_kerja_id
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN jabatan_fungsional jf ON jf.id = pg.jabatan_fungsional_id
            WHERE pg.tipe_pegawai = 'dosen'
            ORDER BY pg.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function jafungLevels(): array
    {
        $stmt = $this->db->query("
            SELECT id, nama_jabatan, angka_kredit_min, angka_kredit_max, urutan, keterangan
            FROM jabatan_fungsional
            ORDER BY urutan ASC, angka_kredit_min ASC, id ASC
        " );

        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $data['tipe_pegawai'] = 'dosen';
        return parent::create($data);
    }

    public function update(int $id, array $data): void
    {
        $data['tipe_pegawai'] = 'dosen';
        parent::update($id, $data);
    }
}

