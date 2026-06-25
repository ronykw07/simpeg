<?php

class UnitKerjaModel extends CrudModel
{
    protected string $table = 'unit_kerja';
    protected array $fillable = ['nama_unit', 'kode_unit', 'keterangan'];
    protected array $nullable = ['kode_unit', 'keterangan'];

    public function all(): array
    {
        return $this->db->query("
            SELECT id, nama_unit, kode_unit, keterangan
            FROM unit_kerja
            ORDER BY nama_unit
        ")->fetchAll();
    }
}
