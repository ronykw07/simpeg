<?php

class KomplainModel extends CrudModel
{
    protected string $table = 'komplain_sarpras';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'kode_komplain', 'pelapor_id', 'kategori_id', 'lokasi', 'judul',
        'deskripsi', 'status', 'petugas_id', 'catatan_admin', 'tanggal_selesai',
        'solusi', 'solusi_by', 'solusi_at'
    ];
    protected array $nullable = [
        'petugas_id', 'catatan_admin', 'tanggal_selesai', 'solusi', 'solusi_by', 'solusi_at'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->ensureSolusiColumns();
    }

    public function forUser(?int $userId, bool $canRespond): array
    {
        if ($canRespond) {
            return $this->all();
        }

        $userId = $this->resolveValidUserId($userId);
        if ($userId <= 0) {
            return [];
        }

        $pelaporColumn = $this->pelaporReferenceTable() === 'pegawai' ? $this->resolvePelaporPegawaiId($userId) : $userId;
        if ($pelaporColumn <= 0) {
            return [];
        }

        $stmt = $this->db->prepare($this->baseSelect() . " WHERE k.pelapor_id = :pelapor_id ORDER BY k.id DESC");
        $stmt->execute(['pelapor_id' => $pelaporColumn]);
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query($this->baseSelect() . " ORDER BY k.id DESC")->fetchAll();
    }

    public function findDetail(int $id): ?array
    {
        $stmt = $this->db->prepare($this->baseSelect() . " WHERE k.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function kategoriOptions(): array
    {
        return $this->db->query("SELECT id, nama_kategori FROM kategori_sarpras ORDER BY nama_kategori")->fetchAll();
    }

    public function createForPelapor(int $userId, array $data): int
    {
        $userId = $this->resolveValidUserId($userId);
        $pegawaiId = $this->resolvePelaporPegawaiId($userId);
        if ($userId <= 0 || $pegawaiId <= 0) {
            throw new RuntimeException('Akun pelapor tidak valid. Pastikan akun login ada di tabel users dan sudah terhubung dengan data pegawai dosen/tendik.');
        }

        // Database kamu saat ini memakai FK komplain_sarpras.pelapor_id -> users.id.
        // Jika suatu saat FK diubah ke pegawai.id, fungsi ini tetap otomatis menyesuaikan.
        $pelaporId = $this->pelaporReferenceTable() === 'pegawai' ? $pegawaiId : $userId;

        $payload = [
            'kode_komplain' => !empty($data['kode_komplain']) ? trim((string)$data['kode_komplain']) : generate_code('KP'),
            'pelapor_id' => $pelaporId,
            'kategori_id' => (int)($data['kategori_id'] ?? 0),
            'lokasi' => trim((string)($data['lokasi'] ?? '')),
            'judul' => trim((string)($data['judul'] ?? '')),
            'deskripsi' => trim((string)($data['deskripsi'] ?? '')),
            'status' => 'diajukan',
        ];

        $id = parent::create($payload);
        $this->addTracking($id, 'diajukan', 'Komplain diajukan oleh pelapor dan menunggu jawaban Kepala Biro Sarpras.', $userId);
        return $id;
    }

    public function updateSolusi(int $id, array $data, int $kepalaBiroId): void
    {
        $kepalaBiroId = $this->resolveValidUserId($kepalaBiroId);
        if ($kepalaBiroId <= 0) {
            throw new RuntimeException('Akun Kepala Biro Sarpras tidak valid.');
        }

        if (!$this->find($id)) {
            throw new RuntimeException('Data komplain tidak ditemukan.');
        }

        $status = strtolower(trim((string)($data['status'] ?? 'dijawab')));
        $allowedStatus = ['diajukan', 'diproses', 'dijawab', 'selesai'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = 'dijawab';
        }

        $solusi = trim((string)($data['solusi'] ?? $data['catatan_admin'] ?? ''));
        $payload = [
            'status' => $status,
            'petugas_id' => $kepalaBiroId,
            'catatan_admin' => $solusi,
            'solusi' => $solusi,
            'solusi_by' => $kepalaBiroId,
            'solusi_at' => $solusi !== '' ? date('Y-m-d H:i:s') : null,
            'tanggal_selesai' => $status === 'selesai' ? date('Y-m-d H:i:s') : null,
        ];

        $payload['id'] = $id;
        $stmt = $this->db->prepare("
            UPDATE komplain_sarpras
            SET status = :status,
                petugas_id = :petugas_id,
                catatan_admin = :catatan_admin,
                solusi = :solusi,
                solusi_by = :solusi_by,
                solusi_at = :solusi_at,
                tanggal_selesai = :tanggal_selesai,
                updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute($payload);

        $note = $solusi ?: match ($status) {
            'diproses' => 'Komplain sedang diproses oleh Kepala Biro Sarpras.',
            'selesai' => 'Komplain selesai dikerjakan.',
            default => 'Status komplain diperbarui oleh Kepala Biro Sarpras.',
        };
        $this->addTracking($id, $status, $note, $kepalaBiroId);
    }

    public function trackingMapForItems(array $items): array
    {
        $ids = array_values(array_filter(array_map(static fn($item) => (int)($item['id'] ?? 0), $items)));
        if (empty($ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("
            SELECT tk.*, u.name AS updated_by_name
            FROM tracking_komplain tk
            LEFT JOIN users u ON u.id = tk.updated_by
            WHERE tk.komplain_id IN ($placeholders)
            ORDER BY tk.created_at ASC, tk.id ASC
        ");
        $stmt->execute($ids);

        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int)$row['komplain_id']][] = $row;
        }
        return $map;
    }

    public function deleteWithTracking(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM tracking_komplain WHERE komplain_id = :id");
        $stmt->execute(['id' => $id]);
        parent::delete($id);
    }

    public function isKepalaBiroSarprasUser(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        if (Auth::hasRole('super_admin') || Auth::hasRole('admin_sarpras')) {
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
                    (LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%sarpras%' AND LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kepala%')
                 OR (LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%sarana%' AND LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kepala%')
                 OR (LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%prasarana%' AND LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kepala%')
                 OR (LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%sarpras%' AND LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kepala%')
                 OR (LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%sarana%' AND LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kepala%')
                 OR (LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%prasarana%' AND LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kepala%')
              )
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);

        return (int)($stmt->fetch()['total'] ?? 0) > 0;
    }

    public function isPegawaiUser(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        $validUserId = $this->resolveValidUserId((int)$userId);
        if ($validUserId <= 0) {
            return false;
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM pegawai WHERE user_id = :user_id AND tipe_pegawai IN ('dosen','tendik')");
        $stmt->execute(['user_id' => $validUserId]);
        return (int)($stmt->fetch()['total'] ?? 0) > 0;
    }

    public function resolveValidUserId(?int $id): int
    {
        if (!$id) {
            return 0;
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return (int)$row['id'];
        }

        $stmt = $this->db->prepare("SELECT user_id FROM pegawai WHERE id = :id AND user_id IS NOT NULL LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row && (int)$row['user_id'] > 0) {
            return (int)$row['user_id'];
        }

        $sessionEmail = Auth::user()['email'] ?? null;
        if ($sessionEmail) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $sessionEmail]);
            $row = $stmt->fetch();
            if ($row) {
                return (int)$row['id'];
            }
        }

        return 0;
    }

    public function resolvePelaporPegawaiId(?int $userId): int
    {
        $userId = $this->resolveValidUserId($userId);
        if ($userId <= 0) {
            return 0;
        }

        $stmt = $this->db->prepare("
            SELECT id
            FROM pegawai
            WHERE user_id = :user_id
              AND tipe_pegawai IN ('dosen','tendik')
            ORDER BY FIELD(tipe_pegawai, 'dosen', 'tendik'), id ASC
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ? (int)$row['id'] : 0;
    }

    private function addTracking(int $komplainId, string $status, string $catatan, int $updatedBy): void
    {
        $updatedBy = $this->resolveValidUserId($updatedBy);
        if ($updatedBy <= 0) {
            $updatedBy = $this->resolveValidUserId(Auth::id());
        }
        if ($updatedBy <= 0) {
            return;
        }
        $stmt = $this->db->prepare("
            INSERT INTO tracking_komplain (komplain_id, status, catatan, updated_by)
            VALUES (:komplain_id, :status, :catatan, :updated_by)
        ");
        $stmt->execute([
            'komplain_id' => $komplainId,
            'status' => $status,
            'catatan' => $catatan,
            'updated_by' => $updatedBy,
        ]);
    }

    private function pelaporReferenceTable(): string
    {
        try {
            $stmt = $this->db->prepare("
                SELECT REFERENCED_TABLE_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'komplain_sarpras'
                  AND COLUMN_NAME = 'pelapor_id'
                  AND REFERENCED_TABLE_NAME IS NOT NULL
                LIMIT 1
            ");
            $stmt->execute();
            $table = strtolower((string)($stmt->fetchColumn() ?: ''));
            if (in_array($table, ['users', 'pegawai'], true)) {
                return $table;
            }
        } catch (Throwable $e) {
            // Jika information_schema tidak bisa dibaca, ikuti struktur SQL bawaan project: users.id.
        }

        return 'users';
    }

    private function baseSelect(): string
    {
        if ($this->pelaporReferenceTable() === 'pegawai') {
            return "
                SELECT k.*, ks.nama_kategori,
                       COALESCE(pg.nama, pelapor.name, '-') AS pelapor,
                       COALESCE(pg.email, pelapor.email, '-') AS pelapor_email,
                       pg.tipe_pegawai,
                       COALESCE(js.nama_jabatan, jf.nama_jabatan, '-') AS jabatan_pelapor,
                       petugas.name AS petugas,
                       solusi_user.name AS solusi_oleh
                FROM komplain_sarpras k
                JOIN kategori_sarpras ks ON ks.id = k.kategori_id
                JOIN pegawai pg ON pg.id = k.pelapor_id
                LEFT JOIN users pelapor ON pelapor.id = pg.user_id
                LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
                LEFT JOIN jabatan_fungsional jf ON jf.id = pg.jabatan_fungsional_id
                LEFT JOIN users petugas ON petugas.id = k.petugas_id
                LEFT JOIN users solusi_user ON solusi_user.id = k.solusi_by
            ";
        }

        return "
            SELECT k.*, ks.nama_kategori,
                   COALESCE(pg.nama, pelapor.name, '-') AS pelapor,
                   COALESCE(pg.email, pelapor.email, '-') AS pelapor_email,
                   pg.tipe_pegawai,
                   COALESCE(js.nama_jabatan, jf.nama_jabatan, '-') AS jabatan_pelapor,
                   petugas.name AS petugas,
                   solusi_user.name AS solusi_oleh
            FROM komplain_sarpras k
            JOIN kategori_sarpras ks ON ks.id = k.kategori_id
            JOIN users pelapor ON pelapor.id = k.pelapor_id
            LEFT JOIN pegawai pg ON pg.user_id = pelapor.id
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN jabatan_fungsional jf ON jf.id = pg.jabatan_fungsional_id
            LEFT JOIN users petugas ON petugas.id = k.petugas_id
            LEFT JOIN users solusi_user ON solusi_user.id = k.solusi_by
        ";
    }

    private function ensureSolusiColumns(): void
    {
        $columns = [
            'solusi' => "ALTER TABLE komplain_sarpras ADD COLUMN solusi TEXT NULL AFTER catatan_admin",
            'solusi_by' => "ALTER TABLE komplain_sarpras ADD COLUMN solusi_by INT NULL AFTER solusi",
            'solusi_at' => "ALTER TABLE komplain_sarpras ADD COLUMN solusi_at DATETIME NULL AFTER solusi_by",
        ];

        foreach ($columns as $column => $sql) {
            try {
                $check = $this->db->prepare("SHOW COLUMNS FROM komplain_sarpras LIKE :column");
                $check->execute(['column' => $column]);
                if (!$check->fetch()) {
                    $this->db->exec($sql);
                }
            } catch (Throwable $e) {
                // Skip automatic patching if database user has no ALTER privilege.
            }
        }

        try {
            $check = $this->db->prepare("SHOW COLUMNS FROM komplain_sarpras LIKE 'status'");
            $check->execute();
            $statusColumn = $check->fetch();
            $statusType = strtolower((string)($statusColumn['Type'] ?? ''));
            if (strpos($statusType, "'dijawab'") === false || strpos($statusType, "'selesai'") === false) {
                $this->db->exec("ALTER TABLE komplain_sarpras MODIFY COLUMN status ENUM('diajukan','diproses','dijawab','selesai') DEFAULT 'diajukan'");
            }
        } catch (Throwable $e) {
            // Existing enum may be different; patch SQL is provided for manual migration.
        }
    }
}
