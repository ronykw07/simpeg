<?php

class SertifikasiDosenModel extends CrudModel
{
    protected string $table = 'sertifikasi_pelatihan_dosen';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'dosen_id', 'jenis', 'nama_kegiatan', 'penyelenggara', 'nomor_sertifikat',
        'tanggal_mulai', 'tanggal_selesai', 'keterangan'
    ];
    protected array $nullable = ['penyelenggara', 'nomor_sertifikat', 'tanggal_mulai', 'tanggal_selesai', 'keterangan'];

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT s.*, pg.nama AS dosen
            FROM sertifikasi_pelatihan_dosen s
            JOIN pegawai pg ON pg.id = s.dosen_id
            ORDER BY s.id DESC
        ");
        return $stmt->fetchAll();
    }
}
