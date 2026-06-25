<?php

class ProposalModel extends CrudModel
{
    protected string $table = 'proposal';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'kode_proposal', 'unit_mahasiswa_id', 'user_id', 'judul', 'jenis_kegiatan',
        'tanggal_kegiatan', 'lokasi_kegiatan', 'anggaran', 'status', 'catatan'
    ];
    protected array $nullable = ['jenis_kegiatan', 'tanggal_kegiatan', 'lokasi_kegiatan', 'catatan'];

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'verifikasi_admin' => 'Verifikasi Kabiro',
        'revisi' => 'Revisi',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
    ];

    public function all(?int $userId = null, bool $showAll = true): array
    {
        $sql = "
            SELECT p.*, um.nama_unit, u.name AS pengaju
            FROM proposal p
            JOIN unit_mahasiswa um ON um.id = p.unit_mahasiswa_id
            JOIN users u ON u.id = p.user_id
        ";

        $params = [];
        if (!$showAll && $userId !== null) {
            $sql .= " WHERE p.user_id = :user_id AND um.user_id = :user_id";
            $params['user_id'] = $userId;
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $this->withDisplayLabels($stmt->fetchAll());
    }

    public function create(array $data): int
    {
        if (empty($data['kode_proposal'])) {
            $data['kode_proposal'] = generate_code('PR');
        }
        if (empty($data['status']) || !array_key_exists($data['status'], self::STATUS_LABELS)) {
            $data['status'] = 'diajukan';
        }
        $this->assertUnitBelongsToUser((int)($data['unit_mahasiswa_id'] ?? 0), (int)($data['user_id'] ?? 0));

        $id = parent::create($data);
        $this->addTracking($id, $data['status'], $data['catatan'] ?? 'Proposal diajukan.', Auth::id() ?? (int)$data['user_id']);

        return $id;
    }

    public function createForStudent(int $userId, array $data): int
    {
        $unit = $this->unitForUser($userId);
        if (!$unit) {
            throw new RuntimeException('Akun mahasiswa belum dimapping ke Unit Mahasiswa.');
        }

        return $this->create([
            'kode_proposal' => $data['kode_proposal'] ?? '',
            'unit_mahasiswa_id' => (int)$unit['id'],
            'user_id' => $userId,
            'judul' => $data['judul'] ?? '',
            'jenis_kegiatan' => $data['jenis_kegiatan'] ?? null,
            'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? null,
            'lokasi_kegiatan' => $data['lokasi_kegiatan'] ?? null,
            'anggaran' => $data['anggaran'] ?? 0,
            'status' => 'diajukan',
            'catatan' => $data['catatan'] ?? null,
        ]);
    }

    public function update(int $id, array $data): void
    {
        if (!empty($data['status']) && !array_key_exists($data['status'], self::STATUS_LABELS)) {
            $data['status'] = 'diajukan';
        }
        if (isset($data['unit_mahasiswa_id'], $data['user_id'])) {
            $this->assertUnitBelongsToUser((int)$data['unit_mahasiswa_id'], (int)$data['user_id']);
        }
        parent::update($id, $data);
        $this->addTracking($id, $data['status'] ?? 'updated', $data['catatan'] ?? 'Proposal diperbarui.', Auth::id() ?? (int)($data['user_id'] ?? 0));
    }

    public function updateForStudent(int $id, int $userId, array $data): void
    {
        $row = $this->find($id);
        $unit = $this->unitForUser($userId);

        if (!$row || !$unit || (int)$row['user_id'] !== $userId || (int)$row['unit_mahasiswa_id'] !== (int)$unit['id']) {
            throw new RuntimeException('Proposal ini tidak ditemukan untuk akun mahasiswa ini.');
        }

        if (!in_array($row['status'], ['draft', 'diajukan', 'revisi'], true)) {
            throw new RuntimeException('Proposal yang sudah diputuskan Kabiro Kemahasiswaan tidak dapat diubah oleh mahasiswa.');
        }

        $status = 'diajukan';
        $catatan = trim((string)($data['catatan'] ?? ''));
        $note = $row['status'] === 'revisi'
            ? ($catatan ?: 'Revisi proposal dikirim ulang oleh mahasiswa.')
            : ($catatan ?: 'Proposal diperbarui oleh mahasiswa.');

        $stmt = $this->db->prepare("
            UPDATE proposal
            SET judul = :judul,
                jenis_kegiatan = :jenis_kegiatan,
                tanggal_kegiatan = :tanggal_kegiatan,
                lokasi_kegiatan = :lokasi_kegiatan,
                anggaran = :anggaran,
                status = :status,
                catatan = :catatan,
                updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            'id' => $id,
            'judul' => trim((string)($data['judul'] ?? $row['judul'])),
            'jenis_kegiatan' => $this->blankToNull($data['jenis_kegiatan'] ?? null),
            'tanggal_kegiatan' => $this->blankToNull($data['tanggal_kegiatan'] ?? null),
            'lokasi_kegiatan' => $this->blankToNull($data['lokasi_kegiatan'] ?? null),
            'anggaran' => $data['anggaran'] ?? $row['anggaran'],
            'status' => $status,
            'catatan' => $catatan !== '' ? $catatan : null,
        ]);

        $this->addTracking($id, $status, $note, $userId);
    }

    public function updateStatus(int $id, string $status, ?string $catatan, int $userId): void
    {
        $row = $this->find($id);
        if (!$row) {
            throw new RuntimeException('Data proposal tidak ditemukan.');
        }

        if (!in_array($status, ['verifikasi_admin', 'revisi', 'disetujui', 'ditolak', 'selesai'], true)) {
            throw new RuntimeException('Status proposal tidak valid.');
        }

        $catatan = trim((string)$catatan);
        if (in_array($status, ['revisi', 'ditolak'], true) && $catatan === '') {
            throw new RuntimeException('Catatan wajib diisi untuk status revisi atau ditolak.');
        }

        $stmt = $this->db->prepare("
            UPDATE proposal
            SET status = :status, catatan = :catatan, updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            'id' => $id,
            'status' => $status,
            'catatan' => $catatan,
        ]);

        $this->addTracking($id, $status, $catatan ?: 'Status proposal diperbarui.', $userId);
    }

    public function canBeEditedByStudent(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare("
            SELECT p.id
            FROM proposal p
            JOIN unit_mahasiswa um ON um.id = p.unit_mahasiswa_id
            WHERE p.id = :id
              AND p.user_id = :user_id
              AND um.user_id = :user_id
              AND p.status IN ('draft', 'diajukan', 'revisi')
            LIMIT 1
        ");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return (bool)$stmt->fetchColumn();
    }

    public function unitForUser(int $userId): ?array
    {
        return (new UnitMahasiswaModel())->findByUserId($userId);
    }

    public function proposalOptions(?int $userId = null, bool $showAll = true): array
    {
        $rows = $this->all($userId, $showAll);
        $options = [];

        foreach ($rows as $row) {
            $options[$row['id']] = $row['kode_proposal'] . ' - ' . $row['judul'];
        }

        return $options;
    }

    public function trackingMapForItems(array $items): array
    {
        $ids = array_values(array_filter(array_map(static fn($item) => (int)($item['id'] ?? 0), $items)));
        if (empty($ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("
            SELECT tp.*, u.name AS updated_by_name
            FROM tracking_proposal tp
            LEFT JOIN users u ON u.id = tp.updated_by
            WHERE tp.proposal_id IN ($placeholders)
            ORDER BY tp.created_at ASC, tp.id ASC
        ");
        $stmt->execute($ids);

        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int)$row['proposal_id']][] = $row;
        }

        return $map;
    }

    public function isKabiroKemahasiswaanUser(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        if (Auth::hasRole(['super_admin', 'kabiro_kemahasiswaan'])) {
            return true;
        }

        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM pegawai pg
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN riwayat_jabatan_struktural rjs ON rjs.pegawai_id = pg.id AND rjs.status = 'active'
            LEFT JOIN jabatan_struktural jsr ON jsr.id = rjs.jabatan_struktural_id
            WHERE pg.user_id = :user_id
              AND (
                    (LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kabiro%' AND LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kemahasiswaan%')
                 OR (LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kepala biro%' AND LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kemahasiswaan%')
                 OR (LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kabiro%' AND LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kemahasiswaan%')
                 OR (LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kepala biro%' AND LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kemahasiswaan%')
              )
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);

        return (int)($stmt->fetch()['total'] ?? 0) > 0;
    }

    private function addTracking(int $proposalId, string $status, ?string $catatan, int $userId): void
    {
        if ($userId <= 0) {
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO tracking_proposal (proposal_id, status, catatan, updated_by)
            VALUES (:proposal_id, :status, :catatan, :updated_by)
        ");
        $stmt->execute([
            'proposal_id' => $proposalId,
            'status' => $status,
            'catatan' => $catatan,
            'updated_by' => $userId,
        ]);
    }

    private function withDisplayLabels(array $rows): array
    {
        foreach ($rows as &$row) {
            $status = (string)($row['status'] ?? '');
            $row['status_label'] = self::STATUS_LABELS[$status] ?? ucfirst($status);
            $row['status_badge'] = $this->statusBadge($status);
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
            'disetujui' => 'success',
            'ditolak' => 'danger',
            'selesai' => 'dark',
            default => 'secondary',
        };
    }

    private function blankToNull($value)
    {
        return $value === '' ? null : $value;
    }

    private function assertUnitBelongsToUser(int $unitId, int $userId): void
    {
        if ($unitId <= 0 || $userId <= 0) {
            throw new RuntimeException('Unit Mahasiswa dan akun pengaju wajib valid.');
        }

        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM unit_mahasiswa
            WHERE id = :unit_id
              AND user_id = :user_id
              AND status = 'active'
        ");
        $stmt->execute([
            'unit_id' => $unitId,
            'user_id' => $userId,
        ]);

        if ((int)($stmt->fetch()['total'] ?? 0) <= 0) {
            throw new RuntimeException('Proposal hanya dapat diajukan oleh akun mahasiswa yang terhubung dengan Unit Mahasiswa tersebut.');
        }
    }
}
