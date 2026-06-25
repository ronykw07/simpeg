<?php

class PengajuanJafungModel extends CrudModel
{
    protected string $table = 'pengajuan_jabatan_fungsional';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'kode_pengajuan', 'dosen_id', 'jabatan_fungsional_tujuan_id',
        'angka_kredit_diajukan', 'status', 'catatan', 'tanggal_pengajuan', 'tanggal_selesai'
    ];
    protected array $nullable = ['catatan', 'tanggal_pengajuan', 'tanggal_selesai'];

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'verifikasi_admin' => 'Lengkap',
        'revisi' => 'Revisi',
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT p.*, pg.nama AS dosen, pg.nidn, jf.nama_jabatan AS tujuan,
                   COALESCE(jf_approved.nama_jabatan, jf_now.nama_jabatan, 'Belum ada') AS jafung_saat_ini
            FROM pengajuan_jabatan_fungsional p
            JOIN pegawai pg ON pg.id = p.dosen_id
            JOIN jabatan_fungsional jf ON jf.id = p.jabatan_fungsional_tujuan_id
            LEFT JOIN jabatan_fungsional jf_now ON jf_now.id = pg.jabatan_fungsional_id
            LEFT JOIN pengajuan_jabatan_fungsional p_approved ON p_approved.id = (
                SELECT p2.id
                FROM pengajuan_jabatan_fungsional p2
                WHERE p2.dosen_id = pg.id AND p2.status = 'disetujui'
                ORDER BY COALESCE(p2.tanggal_selesai, p2.updated_at, p2.created_at) DESC, p2.id DESC
                LIMIT 1
            )
            LEFT JOIN jabatan_fungsional jf_approved ON jf_approved.id = p_approved.jabatan_fungsional_tujuan_id
            ORDER BY p.id DESC
        ");
        return $this->withDisplayLabels($stmt->fetchAll());
    }

    public function allForDosen(int $userId): array
    {
        $dosenId = $this->dosenIdByUser($userId);
        if ($dosenId <= 0) {
            return [];
        }

        $stmt = $this->db->prepare("
            SELECT p.*, pg.nama AS dosen, pg.nidn, jf.nama_jabatan AS tujuan,
                   COALESCE(jf_approved.nama_jabatan, jf_now.nama_jabatan, 'Belum ada') AS jafung_saat_ini
            FROM pengajuan_jabatan_fungsional p
            JOIN pegawai pg ON pg.id = p.dosen_id
            JOIN jabatan_fungsional jf ON jf.id = p.jabatan_fungsional_tujuan_id
            LEFT JOIN jabatan_fungsional jf_now ON jf_now.id = pg.jabatan_fungsional_id
            LEFT JOIN pengajuan_jabatan_fungsional p_approved ON p_approved.id = (
                SELECT p2.id
                FROM pengajuan_jabatan_fungsional p2
                WHERE p2.dosen_id = pg.id AND p2.status = 'disetujui'
                ORDER BY COALESCE(p2.tanggal_selesai, p2.updated_at, p2.created_at) DESC, p2.id DESC
                LIMIT 1
            )
            LEFT JOIN jabatan_fungsional jf_approved ON jf_approved.id = p_approved.jabatan_fungsional_tujuan_id
            WHERE p.dosen_id = :dosen_id
            ORDER BY p.id DESC
        ");
        $stmt->execute(['dosen_id' => $dosenId]);
        return $this->withDisplayLabels($stmt->fetchAll());
    }

    public function dosenIdByUser(int $userId): int
    {
        $stmt = $this->db->prepare("SELECT id FROM pegawai WHERE user_id = :user_id AND tipe_pegawai = 'dosen' LIMIT 1");
        $stmt->execute(['user_id' => $userId]);
        return (int)($stmt->fetchColumn() ?: 0);
    }


    public function currentDosenByUser(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT pg.*, uk.nama_unit, js.nama_jabatan AS jabatan_struktural,
                   COALESCE(jf_approved.id, jf.id) AS jabatan_fungsional_id,
                   COALESCE(jf_approved.nama_jabatan, jf.nama_jabatan) AS jabatan_fungsional,
                   COALESCE(jf_approved.urutan, jf.urutan) AS jafung_urutan,
                   COALESCE(jf_approved.angka_kredit_min, jf.angka_kredit_min) AS jafung_ak_min,
                   COALESCE(jf_approved.angka_kredit_max, jf.angka_kredit_max) AS jafung_ak_max,
                   COALESCE(jf_approved.keterangan, jf.keterangan) AS jafung_keterangan
            FROM pegawai pg
            LEFT JOIN unit_kerja uk ON uk.id = pg.unit_kerja_id
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN jabatan_fungsional jf ON jf.id = pg.jabatan_fungsional_id
            LEFT JOIN pengajuan_jabatan_fungsional p_approved ON p_approved.id = (
                SELECT p2.id
                FROM pengajuan_jabatan_fungsional p2
                WHERE p2.dosen_id = pg.id AND p2.status = 'disetujui'
                ORDER BY COALESCE(p2.tanggal_selesai, p2.updated_at, p2.created_at) DESC, p2.id DESC
                LIMIT 1
            )
            LEFT JOIN jabatan_fungsional jf_approved ON jf_approved.id = p_approved.jabatan_fungsional_tujuan_id
            WHERE pg.user_id = :user_id AND pg.tipe_pegawai = 'dosen'
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function jafungLevels(): array
    {
        $stmt = $this->db->query("
            SELECT id, nama_jabatan, angka_kredit_min, angka_kredit_max, urutan, keterangan
            FROM jabatan_fungsional
            ORDER BY urutan ASC, angka_kredit_min ASC, id ASC
        ");
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        if (empty($data['kode_pengajuan'])) {
            $data['kode_pengajuan'] = generate_code('JF');
        }

        $id = parent::create($data);
        $this->addTracking($id, $data['status'] ?? 'draft', $data['catatan'] ?? null);
        return $id;
    }

    public function createForDosen(int $userId, array $data): int
    {
        $dosenId = $this->dosenIdByUser($userId);
        if ($dosenId <= 0) {
            throw new RuntimeException('Akun dosen belum terhubung dengan data pegawai dosen.');
        }

        $status = $data['status'] ?? 'draft';
        if (!in_array($status, ['draft', 'diajukan'], true)) {
            $status = 'draft';
        }

        return $this->create([
            'kode_pengajuan' => $data['kode_pengajuan'] ?? '',
            'dosen_id' => $dosenId,
            'jabatan_fungsional_tujuan_id' => $data['jabatan_fungsional_tujuan_id'] ?? null,
            'angka_kredit_diajukan' => $data['angka_kredit_diajukan'] ?? 0,
            'status' => $status,
            'tanggal_pengajuan' => $status === 'diajukan' ? date('Y-m-d H:i:s') : null,
            'catatan' => $data['catatan'] ?? null,
        ]);
    }

    public function updateForDosen(int $id, int $userId, array $data): void
    {
        $row = $this->find($id);
        $dosenId = $this->dosenIdByUser($userId);

        if (!$row || (int)$row['dosen_id'] !== $dosenId) {
            throw new RuntimeException('Data pengajuan tidak ditemukan untuk akun dosen ini.');
        }

        if (!in_array($row['status'], ['draft', 'revisi'], true)) {
            throw new RuntimeException('Pengajuan yang sudah diproses Biro Kepegawaian tidak dapat diubah oleh dosen.');
        }

        $status = $data['status'] ?? 'draft';
        if (!in_array($status, ['draft', 'diajukan'], true)) {
            $status = 'draft';
        }

        parent::update($id, [
            'jabatan_fungsional_tujuan_id' => $data['jabatan_fungsional_tujuan_id'] ?? $row['jabatan_fungsional_tujuan_id'],
            'angka_kredit_diajukan' => $data['angka_kredit_diajukan'] ?? $row['angka_kredit_diajukan'],
            'status' => $status,
            'tanggal_pengajuan' => $status === 'diajukan' ? date('Y-m-d H:i:s') : null,
            'catatan' => $data['catatan'] ?? null,
        ]);
        $this->addTracking($id, $status, $data['catatan'] ?? null);
    }

    public function updateByBiro(int $id, array $data): void
    {
        $rowBefore = $this->find($id);
        if (!$rowBefore) {
            throw new RuntimeException('Data pengajuan jafung tidak ditemukan.');
        }

        $status = $data['status'] ?? 'diajukan';
        if (!array_key_exists($status, self::STATUS_LABELS)) {
            $status = 'diajukan';
        }

        if ($status === 'diajukan' && empty($data['tanggal_pengajuan'])) {
            $data['tanggal_pengajuan'] = date('Y-m-d H:i:s');
        }
        if (in_array($status, ['disetujui', 'ditolak'], true) && empty($data['tanggal_selesai'])) {
            $data['tanggal_selesai'] = date('Y-m-d H:i:s');
        }
        if (!in_array($status, ['disetujui', 'ditolak'], true)) {
            $data['tanggal_selesai'] = null;
        }

        $this->db->beginTransaction();
        try {
            parent::update($id, $data);
            $this->addTracking($id, $status, $data['catatan'] ?? null);

            $rowAfter = $this->find($id);
            if ($rowAfter && $status === 'disetujui') {
                $this->syncApprovedJafung((int)$rowAfter['dosen_id']);
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function deleteWithTracking(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("DELETE FROM tracking_jabatan_fungsional WHERE pengajuan_id = :id");
            $stmt->execute(['id' => $id]);

            parent::delete($id);
            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    private function syncApprovedJafung(int $dosenId): void
    {
        $stmt = $this->db->prepare("
            SELECT jabatan_fungsional_tujuan_id
            FROM pengajuan_jabatan_fungsional
            WHERE dosen_id = :dosen_id AND status = 'disetujui'
            ORDER BY COALESCE(tanggal_selesai, updated_at, created_at) DESC, id DESC
            LIMIT 1
        ");
        $stmt->execute(['dosen_id' => $dosenId]);
        $jafungId = (int)($stmt->fetchColumn() ?: 0);

        if ($jafungId > 0) {
            $update = $this->db->prepare("UPDATE pegawai SET jabatan_fungsional_id = :jf, updated_at = NOW() WHERE id = :dosen_id AND tipe_pegawai = 'dosen'");
            $update->execute([
                'jf' => $jafungId,
                'dosen_id' => $dosenId,
            ]);
        }
    }

    public function tracking(int $pengajuanId): array
    {
        $stmt = $this->db->prepare("
            SELECT t.*, u.name AS updated_by_name
            FROM tracking_jabatan_fungsional t
            LEFT JOIN users u ON u.id = t.updated_by
            WHERE t.pengajuan_id = :id
            ORDER BY t.created_at ASC, t.id ASC
        ");
        $stmt->execute(['id' => $pengajuanId]);
        return $this->withDisplayLabels($stmt->fetchAll());
    }

    public function addTracking(int $pengajuanId, string $status, ?string $catatan = null): void
    {
        $userId = Auth::id() ?: 1;
        $stmt = $this->db->prepare("
            INSERT INTO tracking_jabatan_fungsional (pengajuan_id, status, catatan, updated_by)
            VALUES (:pengajuan_id, :status, :catatan, :updated_by)
        ");
        $stmt->execute([
            'pengajuan_id' => $pengajuanId,
            'status' => $status,
            'catatan' => $catatan,
            'updated_by' => $userId,
        ]);
    }

    private function withDisplayLabels(array $rows): array
    {
        foreach ($rows as &$row) {
            $row['status_label'] = self::STATUS_LABELS[$row['status']] ?? ucfirst((string)$row['status']);
            $row['status_badge'] = $this->statusBadge((string)$row['status']);
        }
        return $rows;
    }

    private function statusBadge(string $status): string
    {
        return match ($status) {
            'draft' => 'secondary',
            'diajukan' => 'info',
            'verifikasi_admin' => 'primary',
            'revisi' => 'warning',
            'diproses' => 'dark',
            'disetujui' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }
}
