<?php

class LitabmasModel extends CrudModel
{
    protected string $table = 'litabmas_proposal';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'periode_id', 'user_id', 'judul', 'abstrak', 'jenis_kegiatan', 
        'dana_usulan', 'file_proposal', 'status',
        'anggota_dosen', 'anggota_mhs', 'sdgs', 'rab', 'surat_pendukung'
    ];

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT p.*, pr.tahun, u.name as pengusul 
            FROM litabmas_proposal p
            JOIN litabmas_periode pr ON pr.id = p.periode_id
            JOIN users u ON u.id = p.user_id
            ORDER BY p.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function getProposalsByUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, pr.tahun 
            FROM litabmas_proposal p
            JOIN litabmas_periode pr ON pr.id = p.periode_id
            WHERE p.user_id = ?
            ORDER BY p.id DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getMaxBudget(int $userId): float
    {
        $stmt = $this->db->prepare("
            SELECT p.nidn, p.jabatan_fungsional_id 
            FROM pegawai p 
            WHERE p.user_id = ? AND p.tipe_pegawai = 'dosen'
        ");
        $stmt->execute([$userId]);
        $pegawai = $stmt->fetch();

        if (!$pegawai) {
            return 3000000;
        }

        $hasNidn = !empty($pegawai['nidn']);
        $jafungId = (int)$pegawai['jabatan_fungsional_id'];

        if (!$hasNidn && $jafungId <= 0) {
            return 3000000;
        }

        if ($hasNidn && $jafungId <= 0) {
            return 4500000;
        }

        // 1 = Asisten Ahli, 2 = Lektor, 3 = Lektor Kepala, 4 = Guru Besar
        if ($jafungId === 1) {
            return 6000000;
        } elseif ($jafungId >= 2) {
            return 9000000;
        }

        return 4500000; // Fallback
    }

    public function getActivePeriode(): ?array
    {
        return $this->db->query("SELECT * FROM litabmas_periode WHERE status = 'aktif' ORDER BY id DESC LIMIT 1")->fetch() ?: null;
    }
}
