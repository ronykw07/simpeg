<?php

class PegawaiModel extends CrudModel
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
            SELECT pg.*, uk.nama_unit, js.nama_jabatan AS jabatan_struktural
            FROM pegawai pg
            LEFT JOIN unit_kerja uk ON uk.id = pg.unit_kerja_id
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            WHERE pg.tipe_pegawai = 'tendik'
            ORDER BY pg.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $data['tipe_pegawai'] = 'tendik';
        $data['nidn'] = null;
        $data['jabatan_fungsional_id'] = null;
        return parent::create($data);
    }

    public function update(int $id, array $data): void
    {
        $data['tipe_pegawai'] = 'tendik';
        $data['nidn'] = null;
        $data['jabatan_fungsional_id'] = null;
        parent::update($id, $data);
    }
}
