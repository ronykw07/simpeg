<?php

class KategoriSarprasModel extends CrudModel
{
    protected string $table = 'kategori_sarpras';
    protected array $fillable = ['nama_kategori', 'deskripsi'];
    protected array $nullable = ['deskripsi'];

    public function all(): array
    {
        $stmt = $this->db->query("SELECT id, nama_kategori, deskripsi FROM kategori_sarpras ORDER BY id");
        return $stmt->fetchAll();
    }
}
