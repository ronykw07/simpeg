<?php

class JabatanStrukturalModel extends CrudModel
{
    protected string $table = 'jabatan_struktural';
    protected array $fillable = ['nama_jabatan', 'level_jabatan', 'keterangan'];
    protected array $nullable = ['level_jabatan', 'keterangan'];

    public function all(): array
    {
        $stmt = $this->db->query("SELECT id, nama_jabatan, level_jabatan, keterangan FROM jabatan_struktural ORDER BY id");
        return $stmt->fetchAll();
    }
}
