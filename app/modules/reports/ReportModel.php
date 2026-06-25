<?php

class ReportModel
{
    private PDO $db;

    public const REPORT_TYPES = [
        'overview' => 'Ringkasan Semua Modul',
        'pegawai' => 'Laporan Kepegawaian',
        'dosen' => 'Laporan Dosen dan Jabatan Fungsional',
        'cuti' => 'Laporan Cuti',
        'sarpras' => 'Laporan Komplain Sarpras',
        'proposal' => 'Laporan Proposal Mahasiswa',
        'jafung' => 'Laporan Pengajuan Jabatan Fungsional',
    ];

    private const STATUS_OPTIONS = [
        'pegawai' => [
            'tetap' => 'Tetap',
            'kontrak' => 'Kontrak',
            'honorer' => 'Honorer',
            'magang' => 'Magang',
        ],
        'dosen' => [
            'tetap' => 'Tetap',
            'kontrak' => 'Kontrak',
            'honorer' => 'Honorer',
            'magang' => 'Magang',
        ],
        'cuti' => [
            'diajukan' => 'Diajukan',
            'disetujui_atasan' => 'Disetujui Atasan',
            'disetujui_hr' => 'Disetujui HR',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ],
        'sarpras' => [
            'diajukan' => 'Diajukan',
            'diproses' => 'Diproses',
            'dijawab' => 'Dijawab',
            'selesai' => 'Selesai',
        ],
        'proposal' => [
            'draft' => 'Draft',
            'diajukan' => 'Diajukan',
            'verifikasi_admin' => 'Verifikasi Kabiro',
            'revisi' => 'Revisi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
        ],
        'jafung' => [
            'draft' => 'Draft',
            'diajukan' => 'Diajukan',
            'verifikasi_admin' => 'Lengkap',
            'revisi' => 'Revisi',
            'diproses' => 'Diproses',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ],
    ];

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function normalizeFilters(array $input): array
    {
        $type = strtolower(trim((string)($input['type'] ?? 'overview')));
        if (!array_key_exists($type, self::REPORT_TYPES)) {
            $type = 'overview';
        }

        $dateFrom = $this->validDate($input['date_from'] ?? null);
        $dateTo = $this->validDate($input['date_to'] ?? null);
        if ($dateFrom && $dateTo && $dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $status = strtolower(trim((string)($input['status'] ?? '')));
        if ($status !== '' && !array_key_exists($status, self::STATUS_OPTIONS[$type] ?? [])) {
            $status = '';
        }

        return [
            'type' => $type,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'status' => $status,
            'unit_kerja_id' => max(0, (int)($input['unit_kerja_id'] ?? 0)),
            'unit_mahasiswa_id' => max(0, (int)($input['unit_mahasiswa_id'] ?? 0)),
        ];
    }

    public function statusOptions(string $type): array
    {
        return self::STATUS_OPTIONS[$type] ?? [];
    }

    public function unitKerjaOptions(): array
    {
        return $this->db->query("SELECT id, nama_unit FROM unit_kerja ORDER BY nama_unit ASC")->fetchAll();
    }

    public function unitMahasiswaOptions(): array
    {
        return $this->db->query("SELECT id, nama_unit FROM unit_mahasiswa ORDER BY nama_unit ASC")->fetchAll();
    }

    public function summary(array $filters): array
    {
        return [
            'tendik' => [
                'label' => 'Tendik',
                'icon' => 'fas fa-users-cog',
                'color' => 'primary',
                'total' => $this->countPegawai('tendik', $filters),
            ],
            'dosen' => [
                'label' => 'Dosen',
                'icon' => 'fas fa-chalkboard-teacher',
                'color' => 'success',
                'total' => $this->countPegawai('dosen', $filters),
            ],
            'cuti' => [
                'label' => 'Pengajuan Cuti',
                'icon' => 'fas fa-calendar-check',
                'color' => 'warning',
                'total' => $this->countRows('cuti', 'c.created_at', $filters),
            ],
            'jafung' => [
                'label' => 'Pengajuan Jafung',
                'icon' => 'fas fa-award',
                'color' => 'secondary',
                'total' => $this->countJafung($filters),
            ],
            'sarpras' => [
                'label' => 'Komplain Sarpras',
                'icon' => 'fas fa-wrench',
                'color' => 'danger',
                'total' => $this->countRows('komplain_sarpras', 'created_at', $filters),
            ],
            'proposal' => [
                'label' => 'Proposal Mahasiswa',
                'icon' => 'fas fa-file-signature',
                'color' => 'info',
                'total' => $this->countRows('proposal', 'created_at', $filters),
            ],
        ];
    }

    public function breakdowns(array $filters): array
    {
        return [
            'Cuti' => $this->statusBreakdown('cuti', 'status', 'created_at', $filters, self::STATUS_OPTIONS['cuti']),
            'Komplain Sarpras' => $this->statusBreakdown('komplain_sarpras', 'status', 'created_at', $filters, self::STATUS_OPTIONS['sarpras']),
            'Proposal Mahasiswa' => $this->statusBreakdown('proposal', 'status', 'created_at', $filters, self::STATUS_OPTIONS['proposal']),
            'Pengajuan Jafung' => $this->statusBreakdown('pengajuan_jabatan_fungsional', 'status', 'created_at', $filters, self::STATUS_OPTIONS['jafung']),
        ];
    }

    public function detailTable(array $filters, int $limit = 300): array
    {
        return match ($filters['type']) {
            'pegawai' => $this->pegawaiTable($filters, $limit),
            'dosen' => $this->dosenTable($filters, $limit),
            'cuti' => $this->cutiTable($filters, $limit),
            'sarpras' => $this->sarprasTable($filters, $limit),
            'proposal' => $this->proposalTable($filters, $limit),
            'jafung' => $this->jafungTable($filters, $limit),
            default => $this->overviewTable($filters),
        };
    }

    public function csvPayload(array $filters): array
    {
        $table = $this->detailTable($filters, 5000);
        $filename = 'laporan-' . $filters['type'] . '-' . date('Ymd-His') . '.csv';

        return [
            'filename' => $filename,
            'headers' => $table['headers'],
            'rows' => $table['rows'],
        ];
    }

    private function overviewTable(array $filters): array
    {
        $summary = $this->summary($filters);

        return [
            'title' => 'Ringkasan Semua Modul',
            'headers' => ['Modul', 'Total', 'Dalam Proses', 'Selesai/Disetujui', 'Ditolak/Revisi'],
            'rows' => [
                [
                    'Kepegawaian Tendik',
                    (string)$summary['tendik']['total'],
                    '-',
                    '-',
                    '-',
                ],
                [
                    'Dosen',
                    (string)$summary['dosen']['total'],
                    '-',
                    '-',
                    '-',
                ],
                [
                    'Cuti',
                    (string)$summary['cuti']['total'],
                    (string)$this->countStatuses('cuti', 'status', ['diajukan', 'disetujui_atasan'], 'created_at', $filters),
                    (string)$this->countStatuses('cuti', 'status', ['disetujui_hr'], 'created_at', $filters),
                    (string)$this->countStatuses('cuti', 'status', ['ditolak', 'dibatalkan'], 'created_at', $filters),
                ],
                [
                    'Komplain Sarpras',
                    (string)$summary['sarpras']['total'],
                    (string)$this->countStatuses('komplain_sarpras', 'status', ['diajukan', 'diproses', 'dijawab'], 'created_at', $filters),
                    (string)$this->countStatuses('komplain_sarpras', 'status', ['selesai'], 'created_at', $filters),
                    '-',
                ],
                [
                    'Proposal Mahasiswa',
                    (string)$summary['proposal']['total'],
                    (string)$this->countStatuses('proposal', 'status', ['draft', 'diajukan', 'verifikasi_admin', 'revisi'], 'created_at', $filters),
                    (string)$this->countStatuses('proposal', 'status', ['disetujui', 'selesai'], 'created_at', $filters),
                    (string)$this->countStatuses('proposal', 'status', ['ditolak'], 'created_at', $filters),
                ],
                [
                    'Pengajuan Jafung',
                    (string)$summary['jafung']['total'],
                    (string)$this->countStatuses('pengajuan_jabatan_fungsional', 'status', ['draft', 'diajukan', 'verifikasi_admin', 'revisi', 'diproses'], 'created_at', $filters),
                    (string)$this->countStatuses('pengajuan_jabatan_fungsional', 'status', ['disetujui'], 'created_at', $filters),
                    (string)$this->countStatuses('pengajuan_jabatan_fungsional', 'status', ['ditolak'], 'created_at', $filters),
                ],
            ],
        ];
    }

    private function pegawaiTable(array $filters, int $limit): array
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, 'pg.created_at', $filters);
        $this->applyStatus($where, $params, 'pg.status_kepegawaian', $filters);
        $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);

        $stmt = $this->db->prepare("
            SELECT pg.*, uk.nama_unit, js.nama_jabatan AS jabatan_struktural, jf.nama_jabatan AS jabatan_fungsional
            FROM pegawai pg
            LEFT JOIN unit_kerja uk ON uk.id = pg.unit_kerja_id
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN jabatan_fungsional jf ON jf.id = pg.jabatan_fungsional_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY pg.tipe_pegawai ASC, pg.nama ASC
            LIMIT {$limit}
        ");
        $stmt->execute($params);

        return [
            'title' => 'Laporan Kepegawaian',
            'headers' => ['Nama', 'Tipe', 'NIP/NIDN', 'Unit Kerja', 'Jabatan', 'Status', 'Email'],
            'rows' => array_map(fn ($row) => [
                $row['nama'] ?? '-',
                $this->label($row['tipe_pegawai'] ?? ''),
                $row['nip'] ?: ($row['nidn'] ?: '-'),
                $row['nama_unit'] ?: '-',
                $row['jabatan_struktural'] ?: ($row['jabatan_fungsional'] ?: '-'),
                $this->label($row['status_kepegawaian'] ?? ''),
                $row['email'] ?: '-',
            ], $stmt->fetchAll()),
        ];
    }

    private function dosenTable(array $filters, int $limit): array
    {
        $params = [];
        $where = ["pg.tipe_pegawai = 'dosen'"];
        $this->applyDateRange($where, $params, 'pg.created_at', $filters);
        $this->applyStatus($where, $params, 'pg.status_kepegawaian', $filters);
        $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);

        $stmt = $this->db->prepare("
            SELECT pg.*, uk.nama_unit, js.nama_jabatan AS jabatan_struktural,
                   COALESCE(jf_approved.nama_jabatan, jf.nama_jabatan, 'Belum ada') AS jabatan_fungsional,
                   COALESCE(jf_approved.angka_kredit_min, jf.angka_kredit_min) AS angka_kredit_min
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
            WHERE " . implode(' AND ', $where) . "
            ORDER BY pg.nama ASC
            LIMIT {$limit}
        ");
        $stmt->execute($params);

        return [
            'title' => 'Laporan Dosen dan Jabatan Fungsional',
            'headers' => ['Nama Dosen', 'NIDN', 'Unit Kerja', 'Jabatan Struktural', 'Jabatan Fungsional', 'AK Minimal', 'Status'],
            'rows' => array_map(fn ($row) => [
                $row['nama'] ?? '-',
                $row['nidn'] ?: '-',
                $row['nama_unit'] ?: '-',
                $row['jabatan_struktural'] ?: '-',
                $row['jabatan_fungsional'] ?: 'Belum ada',
                $row['angka_kredit_min'] !== null ? (string)$row['angka_kredit_min'] : '-',
                $this->label($row['status_kepegawaian'] ?? ''),
            ], $stmt->fetchAll()),
        ];
    }

    private function cutiTable(array $filters, int $limit): array
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, 'c.created_at', $filters);
        $this->applyStatus($where, $params, 'c.status', $filters);
        $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);

        $stmt = $this->db->prepare("
            SELECT c.*, pg.nama, pg.tipe_pegawai, uk.nama_unit, approver.name AS approved_by_name
            FROM cuti c
            JOIN pegawai pg ON pg.id = c.pegawai_id
            LEFT JOIN unit_kerja uk ON uk.id = pg.unit_kerja_id
            LEFT JOIN users approver ON approver.id = c.approved_by
            WHERE " . implode(' AND ', $where) . "
            ORDER BY c.created_at DESC, c.id DESC
            LIMIT {$limit}
        ");
        $stmt->execute($params);

        return [
            'title' => 'Laporan Cuti',
            'headers' => ['Kode', 'Pegawai', 'Tipe', 'Unit Kerja', 'Jenis Cuti', 'Tanggal', 'Hari', 'Status', 'Approver'],
            'rows' => array_map(fn ($row) => [
                $row['kode_cuti'] ?? '-',
                $row['nama'] ?? '-',
                $this->label($row['tipe_pegawai'] ?? ''),
                $row['nama_unit'] ?: '-',
                $this->label($row['jenis_cuti'] ?? ''),
                $this->formatDate($row['tanggal_mulai'] ?? null) . ' - ' . $this->formatDate($row['tanggal_selesai'] ?? null),
                (string)($row['jumlah_hari'] ?? 0),
                $this->statusLabel('cuti', $row['status'] ?? ''),
                $row['approved_by_name'] ?: '-',
            ], $stmt->fetchAll()),
        ];
    }

    private function sarprasTable(array $filters, int $limit): array
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, 'k.created_at', $filters);
        $this->applyStatus($where, $params, 'k.status', $filters);

        $stmt = $this->db->prepare("
            SELECT k.*, ks.nama_kategori,
                   COALESCE(pg.nama, pelapor.name, '-') AS pelapor,
                   petugas.name AS petugas
            FROM komplain_sarpras k
            JOIN kategori_sarpras ks ON ks.id = k.kategori_id
            JOIN users pelapor ON pelapor.id = k.pelapor_id
            LEFT JOIN pegawai pg ON pg.user_id = pelapor.id
            LEFT JOIN users petugas ON petugas.id = k.petugas_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY k.created_at DESC, k.id DESC
            LIMIT {$limit}
        ");
        $stmt->execute($params);

        return [
            'title' => 'Laporan Komplain Sarpras',
            'headers' => ['Kode', 'Pelapor', 'Kategori', 'Lokasi', 'Judul', 'Status', 'Petugas', 'Tanggal Lapor', 'Tanggal Selesai'],
            'rows' => array_map(fn ($row) => [
                $row['kode_komplain'] ?? '-',
                $row['pelapor'] ?? '-',
                $row['nama_kategori'] ?? '-',
                $row['lokasi'] ?? '-',
                $row['judul'] ?? '-',
                $this->statusLabel('sarpras', $row['status'] ?? ''),
                $row['petugas'] ?: '-',
                $this->formatDateTime($row['created_at'] ?? null),
                $this->formatDateTime($row['tanggal_selesai'] ?? null),
            ], $stmt->fetchAll()),
        ];
    }

    private function proposalTable(array $filters, int $limit): array
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, 'p.created_at', $filters);
        $this->applyStatus($where, $params, 'p.status', $filters);
        $this->applyUnitMahasiswa($where, $params, 'p.unit_mahasiswa_id', $filters);

        $stmt = $this->db->prepare("
            SELECT p.*, um.nama_unit, u.name AS pengaju
            FROM proposal p
            JOIN unit_mahasiswa um ON um.id = p.unit_mahasiswa_id
            JOIN users u ON u.id = p.user_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY p.created_at DESC, p.id DESC
            LIMIT {$limit}
        ");
        $stmt->execute($params);

        return [
            'title' => 'Laporan Proposal Mahasiswa',
            'headers' => ['Kode', 'Unit', 'Pengaju', 'Judul', 'Jenis Kegiatan', 'Tanggal Kegiatan', 'Anggaran', 'Status'],
            'rows' => array_map(fn ($row) => [
                $row['kode_proposal'] ?? '-',
                $row['nama_unit'] ?? '-',
                $row['pengaju'] ?? '-',
                $row['judul'] ?? '-',
                $row['jenis_kegiatan'] ?: '-',
                $this->formatDate($row['tanggal_kegiatan'] ?? null),
                $this->formatMoney($row['anggaran'] ?? 0),
                $this->statusLabel('proposal', $row['status'] ?? ''),
            ], $stmt->fetchAll()),
        ];
    }

    private function jafungTable(array $filters, int $limit): array
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, 'p.created_at', $filters);
        $this->applyStatus($where, $params, 'p.status', $filters);
        $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);

        $stmt = $this->db->prepare("
            SELECT p.*, pg.nama AS dosen, pg.nidn, uk.nama_unit,
                   COALESCE(jf_now.nama_jabatan, 'Belum ada') AS jafung_saat_ini,
                   jf.nama_jabatan AS tujuan
            FROM pengajuan_jabatan_fungsional p
            JOIN pegawai pg ON pg.id = p.dosen_id
            LEFT JOIN unit_kerja uk ON uk.id = pg.unit_kerja_id
            LEFT JOIN jabatan_fungsional jf_now ON jf_now.id = pg.jabatan_fungsional_id
            JOIN jabatan_fungsional jf ON jf.id = p.jabatan_fungsional_tujuan_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY p.created_at DESC, p.id DESC
            LIMIT {$limit}
        ");
        $stmt->execute($params);

        return [
            'title' => 'Laporan Pengajuan Jabatan Fungsional',
            'headers' => ['Kode', 'Dosen', 'NIDN', 'Unit Kerja', 'Jafung Saat Ini', 'Tujuan', 'Angka Kredit', 'Status', 'Tanggal Pengajuan'],
            'rows' => array_map(fn ($row) => [
                $row['kode_pengajuan'] ?? '-',
                $row['dosen'] ?? '-',
                $row['nidn'] ?: '-',
                $row['nama_unit'] ?: '-',
                $row['jafung_saat_ini'] ?: 'Belum ada',
                $row['tujuan'] ?? '-',
                (string)($row['angka_kredit_diajukan'] ?? 0),
                $this->statusLabel('jafung', $row['status'] ?? ''),
                $this->formatDateTime($row['tanggal_pengajuan'] ?? null),
            ], $stmt->fetchAll()),
        ];
    }

    private function countPegawai(string $type, array $filters): int
    {
        $params = ['type' => $type];
        $where = ['tipe_pegawai = :type'];
        $this->applyDateRange($where, $params, 'created_at', $filters);
        $this->applyUnitKerja($where, $params, 'unit_kerja_id', $filters);

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pegawai WHERE " . implode(' AND ', $where));
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    private function countRows(string $table, string $dateColumn, array $filters): int
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, $dateColumn, $filters);

        if ($table === 'cuti') {
            $sql = "
                SELECT COUNT(*)
                FROM cuti c
                JOIN pegawai pg ON pg.id = c.pegawai_id
                WHERE " . implode(' AND ', $where);
            if (!empty($filters['unit_kerja_id'])) {
                $sql .= ' AND pg.unit_kerja_id = :unit_kerja_id';
                $params['unit_kerja_id'] = (int)$filters['unit_kerja_id'];
            }
        } elseif ($table === 'proposal') {
            $sql = "SELECT COUNT(*) FROM proposal WHERE " . implode(' AND ', $where);
            if (!empty($filters['unit_mahasiswa_id'])) {
                $sql .= ' AND unit_mahasiswa_id = :unit_mahasiswa_id';
                $params['unit_mahasiswa_id'] = (int)$filters['unit_mahasiswa_id'];
            }
        } else {
            $sql = "SELECT COUNT(*) FROM {$table} WHERE " . implode(' AND ', $where);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    private function statusBreakdown(string $table, string $statusColumn, string $dateColumn, array $filters, array $labels): array
    {
        $params = [];
        $where = ['1=1'];
        $from = $table;

        if ($table === 'cuti') {
            $from = 'cuti c JOIN pegawai pg ON pg.id = c.pegawai_id';
            $statusColumn = $this->qualifyColumn($statusColumn, 'c');
            $dateColumn = $this->qualifyColumn($dateColumn, 'c');
            $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);
        } elseif ($table === 'proposal') {
            $from = 'proposal p';
            $statusColumn = $this->qualifyColumn($statusColumn, 'p');
            $dateColumn = $this->qualifyColumn($dateColumn, 'p');
            $this->applyUnitMahasiswa($where, $params, 'p.unit_mahasiswa_id', $filters);
        } elseif ($table === 'pengajuan_jabatan_fungsional') {
            $from = 'pengajuan_jabatan_fungsional p JOIN pegawai pg ON pg.id = p.dosen_id';
            $statusColumn = $this->qualifyColumn($statusColumn, 'p');
            $dateColumn = $this->qualifyColumn($dateColumn, 'p');
            $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);
        }

        $this->applyDateRange($where, $params, $dateColumn, $filters);

        $stmt = $this->db->prepare("
            SELECT {$statusColumn} AS status, COUNT(*) AS total
            FROM {$from}
            WHERE " . implode(' AND ', $where) . "
            GROUP BY {$statusColumn}
        ");
        $stmt->execute($params);

        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $status = (string)$row['status'];
            $rows[] = [
                'status' => $status,
                'label' => $labels[$status] ?? $this->label($status),
                'total' => (int)$row['total'],
            ];
        }

        return $rows;
    }

    private function countStatuses(string $table, string $statusColumn, array $statuses, string $dateColumn, array $filters): int
    {
        $params = [];
        $where = ['1=1'];
        $from = $table;

        if ($table === 'cuti') {
            $from = 'cuti c JOIN pegawai pg ON pg.id = c.pegawai_id';
            $statusColumn = $this->qualifyColumn($statusColumn, 'c');
            $dateColumn = $this->qualifyColumn($dateColumn, 'c');
            $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);
        } elseif ($table === 'proposal') {
            $from = 'proposal p';
            $statusColumn = $this->qualifyColumn($statusColumn, 'p');
            $dateColumn = $this->qualifyColumn($dateColumn, 'p');
            $this->applyUnitMahasiswa($where, $params, 'p.unit_mahasiswa_id', $filters);
        } elseif ($table === 'pengajuan_jabatan_fungsional') {
            $from = 'pengajuan_jabatan_fungsional p JOIN pegawai pg ON pg.id = p.dosen_id';
            $statusColumn = $this->qualifyColumn($statusColumn, 'p');
            $dateColumn = $this->qualifyColumn($dateColumn, 'p');
            $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);
        }

        $this->applyDateRange($where, $params, $dateColumn, $filters);

        $placeholders = [];
        foreach ($statuses as $index => $status) {
            $key = 'status_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = $status;
        }

        $where[] = "{$statusColumn} IN (" . implode(',', $placeholders) . ")";
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$from} WHERE " . implode(' AND ', $where));
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    private function countJafung(array $filters): int
    {
        $params = [];
        $where = ['1=1'];
        $this->applyDateRange($where, $params, 'p.created_at', $filters);
        $this->applyUnitKerja($where, $params, 'pg.unit_kerja_id', $filters);

        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM pengajuan_jabatan_fungsional p
            JOIN pegawai pg ON pg.id = p.dosen_id
            WHERE " . implode(' AND ', $where)
        );
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    private function applyDateRange(array &$where, array &$params, string $column, array $filters): void
    {
        if (!empty($filters['date_from'])) {
            $where[] = "DATE({$column}) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where[] = "DATE({$column}) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }
    }

    private function applyStatus(array &$where, array &$params, string $column, array $filters): void
    {
        if (!empty($filters['status'])) {
            $where[] = "{$column} = :status";
            $params['status'] = $filters['status'];
        }
    }

    private function applyUnitKerja(array &$where, array &$params, string $column, array $filters): void
    {
        if (!empty($filters['unit_kerja_id'])) {
            $where[] = "{$column} = :unit_kerja_id";
            $params['unit_kerja_id'] = (int)$filters['unit_kerja_id'];
        }
    }

    private function applyUnitMahasiswa(array &$where, array &$params, string $column, array $filters): void
    {
        if (!empty($filters['unit_mahasiswa_id'])) {
            $where[] = "{$column} = :unit_mahasiswa_id";
            $params['unit_mahasiswa_id'] = (int)$filters['unit_mahasiswa_id'];
        }
    }

    private function qualifyColumn(string $column, string $alias): string
    {
        return str_contains($column, '.') ? $column : $alias . '.' . $column;
    }

    private function validDate($date): ?string
    {
        $date = trim((string)$date);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return null;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $date));
        return checkdate($month, $day, $year) ? $date : null;
    }

    private function statusLabel(string $type, string $status): string
    {
        return self::STATUS_OPTIONS[$type][$status] ?? $this->label($status);
    }

    private function label(string $value): string
    {
        return ucwords(str_replace('_', ' ', $value));
    }

    private function formatDate(?string $date): string
    {
        if (!$date) {
            return '-';
        }

        return date('d/m/Y', strtotime($date));
    }

    private function formatDateTime(?string $date): string
    {
        if (!$date) {
            return '-';
        }

        return date('d/m/Y H:i', strtotime($date));
    }

    private function formatMoney($amount): string
    {
        return 'Rp ' . number_format((float)$amount, 0, ',', '.');
    }
}
