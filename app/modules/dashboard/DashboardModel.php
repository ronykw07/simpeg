<?php

class DashboardModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function counts(): array
    {
        return [
            'tendik' => $this->countWhere('pegawai', "tipe_pegawai = 'tendik'"),
            'dosen' => $this->countWhere('pegawai', "tipe_pegawai = 'dosen'"),
            'cuti' => $this->countAll('cuti'),
            'jafung' => $this->countAll('pengajuan_jabatan_fungsional'),
            'komplain' => $this->countAll('komplain_sarpras'),
            'proposal' => $this->countAll('proposal'),
        ];
    }

    public function isBiroKepegawaianDashboardUser(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        $stmt = $this->db->prepare("\n            SELECT COUNT(*) AS total\n            FROM pegawai pg\n            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id\n            LEFT JOIN riwayat_jabatan_struktural rjs ON rjs.pegawai_id = pg.id AND rjs.status = 'active'\n            LEFT JOIN jabatan_struktural jsr ON jsr.id = rjs.jabatan_struktural_id\n            WHERE pg.user_id = :user_id\n              AND pg.tipe_pegawai = 'tendik'\n              AND (\n                    LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%biro kepegawaian%'\n                 OR LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kepegawaian%'\n                 OR LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%biro kepegawaian%'\n                 OR LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kepegawaian%'\n              )\n            LIMIT 1\n        ");
        $stmt->execute(['user_id' => $userId]);

        return (int)($stmt->fetch()['total'] ?? 0) > 0;
    }

    public function biroKepegawaianStats(): array
    {
        $jafungRows = $this->db->query("\n            SELECT jf.nama_jabatan, COUNT(pg.id) AS total\n            FROM jabatan_fungsional jf\n            LEFT JOIN pegawai pg ON pg.jabatan_fungsional_id = jf.id AND pg.tipe_pegawai = 'dosen'\n            GROUP BY jf.id, jf.nama_jabatan, jf.urutan\n            ORDER BY jf.urutan ASC, jf.nama_jabatan ASC\n        ")->fetchAll();

        $breakdown = [
            'Asisten Ahli' => 0,
            'Lektor' => 0,
            'Lektor Kepala' => 0,
            'Guru Besar' => 0,
        ];

        foreach ($jafungRows as $row) {
            $name = trim((string)$row['nama_jabatan']);
            $total = (int)$row['total'];
            $normalized = strtolower($name);

            if (strpos($normalized, 'asisten ahli') !== false || preg_match('/(^|\s)aa($|\s)/', $normalized)) {
                $breakdown['Asisten Ahli'] += $total;
                continue;
            }

            if (strpos($normalized, 'lektor kepala') !== false) {
                $breakdown['Lektor Kepala'] += $total;
                continue;
            }

            if (strpos($normalized, 'guru besar') !== false || strpos($normalized, 'profesor') !== false) {
                $breakdown['Guru Besar'] += $total;
                continue;
            }

            if (strpos($normalized, 'lektor') !== false) {
                $breakdown['Lektor'] += $total;
            }
        }

        return [
            'total_dosen' => $this->countWhere('pegawai', "tipe_pegawai = 'dosen'"),
            'total_tendik' => $this->countWhere('pegawai', "tipe_pegawai = 'tendik'"),
            'jafung_breakdown' => $breakdown,
        ];
    }

    public function mahasiswaCounts(int $userId): array
    {
        $unit = $this->unitMahasiswaForUser($userId);
        $unitId = $unit ? (int)$unit['id'] : 0;

        $proposalTotal = 0;
        $proposalPending = 0;
        $proposalApproved = 0;
        $proposalRejected = 0;
        $komplainTotal = 0;

        if ($unitId > 0) {
            $stmt = $this->db->prepare("
                SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status IN ('diajukan','verifikasi_admin','revisi') THEN 1 ELSE 0 END) AS pending,
                    SUM(CASE WHEN status IN ('disetujui','selesai') THEN 1 ELSE 0 END) AS approved,
                    SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) AS rejected
                FROM proposal
                WHERE user_id = :user_id AND unit_mahasiswa_id = :unit_id
            ");
            $stmt->execute(['user_id' => $userId, 'unit_id' => $unitId]);
            $row = $stmt->fetch();
            $proposalTotal = (int)($row['total'] ?? 0);
            $proposalPending = (int)($row['pending'] ?? 0);
            $proposalApproved = (int)($row['approved'] ?? 0);
            $proposalRejected = (int)($row['rejected'] ?? 0);
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM komplain_sarpras WHERE pelapor_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $komplainTotal = (int)($stmt->fetch()['total'] ?? 0);

        return [
            'unit_nama' => $unit['nama_unit'] ?? null,
            'proposal_total' => $proposalTotal,
            'proposal_pending' => $proposalPending,
            'proposal_approved' => $proposalApproved,
            'proposal_rejected' => $proposalRejected,
            'komplain_total' => $komplainTotal,
        ];
    }

    public function mahasiswaNotifications(int $userId): array
    {
        $unit = $this->unitMahasiswaForUser($userId);
        $unitId = $unit ? (int)$unit['id'] : 0;

        $items = [];

        if ($unitId > 0) {
            $stmt = $this->db->prepare("
                SELECT p.id, p.kode_proposal, p.judul, p.status, p.catatan, p.created_at, p.updated_at
                FROM proposal p
                WHERE p.user_id = :user_id AND p.unit_mahasiswa_id = :unit_id
                ORDER BY COALESCE(p.updated_at, p.created_at) DESC, p.id DESC
                LIMIT 5
            ");
            $stmt->execute(['user_id' => $userId, 'unit_id' => $unitId]);

            foreach ($stmt->fetchAll() as $row) {
                $items[] = [
                    'icon' => 'fas fa-file-signature',
                    'color' => $this->proposalNotifColor((string)$row['status']),
                    'badge' => 'Proposal',
                    'title' => 'Status: ' . $this->proposalStatusLabel((string)$row['status']),
                    'message' => ($row['kode_proposal'] ?? '-') . ' — ' . ($row['judul'] ?? '-'),
                    'meta' => !empty($row['catatan']) ? $row['catatan'] : 'Proposal ' . $this->proposalStatusLabel((string)$row['status']),
                    'link' => url('/proposal'),
                    'sort_at' => $row['updated_at'] ?: ($row['created_at'] ?? ''),
                ];
            }
        }

        $stmt = $this->db->prepare("
            SELECT k.id, k.judul, k.status, k.created_at, k.updated_at
            FROM komplain_sarpras k
            WHERE k.pelapor_id = :user_id
            ORDER BY COALESCE(k.updated_at, k.created_at) DESC, k.id DESC
            LIMIT 3
        ");
        $stmt->execute(['user_id' => $userId]);

        foreach ($stmt->fetchAll() as $row) {
            $items[] = [
                'icon' => 'fas fa-wrench',
                'color' => $this->komplainNotifColor((string)$row['status']),
                'badge' => 'Sarpras',
                'title' => 'Komplain: ' . $this->label((string)$row['status']),
                'message' => $row['judul'] ?? '-',
                'meta' => 'Komplain Sarpras',
                'link' => url('/komplain'),
                'sort_at' => $row['updated_at'] ?: ($row['created_at'] ?? ''),
            ];
        }

        usort($items, static fn (array $a, array $b): int => strcmp((string)($b['sort_at'] ?? ''), (string)($a['sort_at'] ?? '')));

        return array_slice($items, 0, 8);
    }

    private function unitMahasiswaForUser(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nama_unit FROM unit_mahasiswa WHERE user_id = :user_id AND status = 'active' LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private function proposalStatusLabel(string $status): string
    {
        return [
            'draft' => 'Draft',
            'diajukan' => 'Diajukan',
            'verifikasi_admin' => 'Verifikasi Kabiro',
            'revisi' => 'Revisi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
        ][$status] ?? $this->label($status);
    }

    private function proposalNotifColor(string $status): string
    {
        return match ($status) {
            'disetujui', 'selesai' => 'success',
            'ditolak' => 'danger',
            'revisi' => 'warning',
            'diajukan', 'verifikasi_admin' => 'info',
            default => 'secondary',
        };
    }

    private function komplainNotifColor(string $status): string
    {
        return match ($status) {
            'selesai' => 'success',
            'dijawab' => 'info',
            'diproses' => 'warning',
            default => 'secondary',
        };
    }

    public function notifications(?int $userId): array
    {
        if (!$userId || Auth::hasRole('mahasiswa')) {
            return [];
        }

        $items = array_merge(
            $this->pendingCutiApprovalNotifications($userId),
            $this->ownCutiNotifications($userId),
            $this->jafungReviewNotifications($userId),
            $this->ownJafungNotifications($userId)
        );

        usort($items, static fn (array $a, array $b): int => strcmp((string)($b['sort_at'] ?? ''), (string)($a['sort_at'] ?? '')));

        return array_slice($items, 0, 8);
    }

    private function pendingCutiApprovalNotifications(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                c.id,
                c.kode_cuti,
                c.jenis_cuti,
                c.tanggal_mulai,
                c.tanggal_selesai,
                c.created_at,
                pg.nama,
                COALESCE(s.label, CONCAT('Approval ', s.urutan)) AS approval_label
            FROM approval_cuti_logs l
            JOIN approval_cuti_rule_steps s ON s.id = l.step_id
            JOIN cuti c ON c.id = l.cuti_id
            JOIN pegawai pg ON pg.id = c.pegawai_id
            WHERE l.approver_user_id = :user_id
              AND l.status = 'pending'
              AND NOT EXISTS (
                    SELECT 1
                    FROM approval_cuti_logs lp
                    JOIN approval_cuti_rule_steps sp ON sp.id = lp.step_id
                    WHERE lp.cuti_id = l.cuti_id
                      AND sp.urutan < s.urutan
                      AND lp.status <> 'approved'
              )
            ORDER BY c.created_at DESC, c.id DESC
            LIMIT 5
        ");
        $stmt->execute(['user_id' => $userId]);

        return array_map(fn (array $row): array => [
            'icon' => 'fas fa-calendar-check',
            'color' => 'warning',
            'badge' => 'Approval Cuti',
            'title' => 'Cuti menunggu persetujuan Anda',
            'message' => ($row['nama'] ?? '-') . ' mengajukan cuti ' . $this->label((string)$row['jenis_cuti']) . ' pada ' . $this->dateRange($row['tanggal_mulai'] ?? null, $row['tanggal_selesai'] ?? null) . '.',
            'meta' => $row['approval_label'] ?? 'Approval',
            'link' => url('/cuti'),
            'sort_at' => $row['created_at'] ?? '',
        ], $stmt->fetchAll());
    }

    private function ownCutiNotifications(int $userId): array
    {
        $profile = $this->pegawaiProfile($userId);
        if (!$profile) {
            return [];
        }

        $stmt = $this->db->prepare("
            SELECT id, kode_cuti, jenis_cuti, tanggal_mulai, tanggal_selesai, status, created_at, updated_at
            FROM cuti
            WHERE pegawai_id = :pegawai_id
            ORDER BY COALESCE(updated_at, created_at) DESC, id DESC
            LIMIT 3
        ");
        $stmt->execute(['pegawai_id' => (int)$profile['id']]);

        return array_map(fn (array $row): array => [
            'icon' => 'fas fa-umbrella-beach',
            'color' => $this->notificationColor((string)$row['status']),
            'badge' => 'Cuti Anda',
            'title' => 'Status cuti: ' . $this->cutiStatusLabel((string)$row['status']),
            'message' => 'Pengajuan ' . ($row['kode_cuti'] ?? '-') . ' untuk ' . $this->dateRange($row['tanggal_mulai'] ?? null, $row['tanggal_selesai'] ?? null) . '.',
            'meta' => $this->label((string)$row['jenis_cuti']),
            'link' => url('/cuti'),
            'sort_at' => $row['updated_at'] ?: ($row['created_at'] ?? ''),
        ], $stmt->fetchAll());
    }

    private function jafungReviewNotifications(int $userId): array
    {
        $canReview = Auth::can('jafung.verify')
            || Auth::hasRole(['super_admin', 'admin_kepegawaian', 'kepala_kepegawaian'])
            || $this->isBiroKepegawaianDashboardUser($userId);

        if (!$canReview) {
            return [];
        }

        $stmt = $this->db->query("
            SELECT p.id, p.kode_pengajuan, p.status, p.created_at, p.updated_at, pg.nama AS dosen, jf.nama_jabatan AS tujuan
            FROM pengajuan_jabatan_fungsional p
            JOIN pegawai pg ON pg.id = p.dosen_id
            JOIN jabatan_fungsional jf ON jf.id = p.jabatan_fungsional_tujuan_id
            WHERE p.status IN ('diajukan', 'verifikasi_admin', 'revisi', 'diproses')
            ORDER BY COALESCE(p.updated_at, p.created_at) DESC, p.id DESC
            LIMIT 5
        ");

        return array_map(fn (array $row): array => [
            'icon' => 'fas fa-award',
            'color' => 'primary',
            'badge' => 'Jabatan Fungsional',
            'title' => 'Pengajuan jafung perlu ditinjau',
            'message' => ($row['dosen'] ?? '-') . ' mengajukan ke ' . ($row['tujuan'] ?? '-') . '.',
            'meta' => $this->jafungStatusLabel((string)$row['status']),
            'link' => url('/pengajuan-jafung'),
            'sort_at' => $row['updated_at'] ?: ($row['created_at'] ?? ''),
        ], $stmt->fetchAll());
    }

    private function ownJafungNotifications(int $userId): array
    {
        $profile = $this->pegawaiProfile($userId);
        if (!$profile || ($profile['tipe_pegawai'] ?? '') !== 'dosen') {
            return [];
        }

        $stmt = $this->db->prepare("
            SELECT p.id, p.kode_pengajuan, p.status, p.created_at, p.updated_at, jf.nama_jabatan AS tujuan
            FROM pengajuan_jabatan_fungsional p
            JOIN jabatan_fungsional jf ON jf.id = p.jabatan_fungsional_tujuan_id
            WHERE p.dosen_id = :dosen_id
            ORDER BY COALESCE(p.updated_at, p.created_at) DESC, p.id DESC
            LIMIT 3
        ");
        $stmt->execute(['dosen_id' => (int)$profile['id']]);

        return array_map(fn (array $row): array => [
            'icon' => 'fas fa-user-graduate',
            'color' => $this->notificationColor((string)$row['status']),
            'badge' => 'Jafung Anda',
            'title' => 'Status jafung: ' . $this->jafungStatusLabel((string)$row['status']),
            'message' => 'Pengajuan ' . ($row['kode_pengajuan'] ?? '-') . ' ke ' . ($row['tujuan'] ?? '-') . '.',
            'meta' => 'Jabatan fungsional',
            'link' => url('/jafung-saya'),
            'sort_at' => $row['updated_at'] ?: ($row['created_at'] ?? ''),
        ], $stmt->fetchAll());
    }

    private function pegawaiProfile(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nama, tipe_pegawai
            FROM pegawai
            WHERE user_id = :user_id
              AND tipe_pegawai IN ('dosen', 'tendik')
            ORDER BY FIELD(tipe_pegawai, 'dosen', 'tendik'), id ASC
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    private function cutiStatusLabel(string $status): string
    {
        return [
            'diajukan' => 'Diajukan',
            'disetujui_atasan' => 'Disetujui Atasan',
            'disetujui_hr' => 'Disetujui Final',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ][$status] ?? $this->label($status);
    }

    private function jafungStatusLabel(string $status): string
    {
        return [
            'draft' => 'Draft',
            'diajukan' => 'Diajukan',
            'verifikasi_admin' => 'Lengkap',
            'revisi' => 'Revisi',
            'diproses' => 'Diproses',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ][$status] ?? $this->label($status);
    }

    private function notificationColor(string $status): string
    {
        return match ($status) {
            'disetujui_hr', 'disetujui' => 'success',
            'ditolak', 'dibatalkan' => 'danger',
            'revisi', 'diajukan' => 'warning',
            'diproses', 'verifikasi_admin', 'disetujui_atasan' => 'info',
            default => 'secondary',
        };
    }

    private function dateRange(?string $start, ?string $end): string
    {
        return tanggal_id($start) . ' - ' . tanggal_id($end);
    }

    private function label(string $value): string
    {
        return ucwords(str_replace('_', ' ', $value));
    }

    private function countAll(string $table): int
    {
        return (int)$this->db->query("SELECT COUNT(*) total FROM {$table}")->fetch()['total'];
    }

    private function countWhere(string $table, string $where): int
    {
        return (int)$this->db->query("SELECT COUNT(*) total FROM {$table} WHERE {$where}")->fetch()['total'];
    }
}
