<?php

class JabatanFungsionalModel extends CrudModel
{
    protected string $table = 'jabatan_fungsional';
    protected array $fillable = ['nama_jabatan', 'angka_kredit_min', 'angka_kredit_max', 'urutan', 'keterangan'];
    protected array $nullable = ['angka_kredit_max', 'keterangan'];

    public function all(): array
    {
        $stmt = $this->db->query("SELECT id, nama_jabatan, angka_kredit_min, angka_kredit_max, urutan, keterangan FROM jabatan_fungsional ORDER BY urutan");
        return $stmt->fetchAll();
    }
}
