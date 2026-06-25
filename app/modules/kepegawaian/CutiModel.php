<?php

class CutiModel extends CrudModel
{
    protected string $table = 'cuti';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = [
        'kode_cuti', 'pegawai_id', 'jenis_cuti', 'tanggal_mulai', 'tanggal_selesai',
        'jumlah_hari', 'alasan', 'status', 'catatan'
    ];
    protected array $nullable = ['catatan'];

    public function all(?int $userId = null, bool $showAll = true): array
    {
        $params = ['user_id' => (int)($userId ?? 0)];
        $where = '';

        if (!$showAll) {
            $where = "
                WHERE pg.user_id = :user_id
                   OR EXISTS (
                        SELECT 1
                        FROM approval_cuti_logs acl_scope
                        WHERE acl_scope.cuti_id = c.id
                          AND acl_scope.approver_user_id = :user_id
                   )
            ";
        }

        $stmt = $this->db->prepare("
            SELECT
                c.*,
                pg.nama,
                pg.tipe_pegawai,
                COALESCE(ac.total_step, 0) AS approval_total,
                COALESCE(ac.approved_step, 0) AS approval_approved,
                current_step.label AS current_approval_label,
                current_step.approver_name AS current_approval_user,
                CASE
                    WHEN current_step.approver_user_id = :user_id THEN 1
                    ELSE 0
                END AS can_approve
            FROM cuti c
            JOIN pegawai pg ON pg.id = c.pegawai_id
            LEFT JOIN (
                SELECT
                    cuti_id,
                    COUNT(*) AS total_step,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_step
                FROM approval_cuti_logs
                GROUP BY cuti_id
            ) ac ON ac.cuti_id = c.id
            LEFT JOIN (
                SELECT
                    l.cuti_id,
                    l.approver_user_id,
                    u.name AS approver_name,
                    COALESCE(s.label, CONCAT('Approval ', s.urutan)) AS label
                FROM approval_cuti_logs l
                JOIN approval_cuti_rule_steps s ON s.id = l.step_id
                JOIN users u ON u.id = l.approver_user_id
                WHERE l.status = 'pending'
                  AND NOT EXISTS (
                        SELECT 1
                        FROM approval_cuti_logs lp
                        JOIN approval_cuti_rule_steps sp ON sp.id = lp.step_id
                        WHERE lp.cuti_id = l.cuti_id
                          AND sp.urutan < s.urutan
                          AND lp.status <> 'approved'
                  )
            ) current_step ON current_step.cuti_id = c.id
            {$where}
            ORDER BY c.id DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        if (empty($data['kode_cuti'])) {
            $data['kode_cuti'] = generate_code('CT');
        }

        if (empty($data['status'])) {
            $data['status'] = 'diajukan';
        }

        $this->db->beginTransaction();

        try {
            $cutiId = parent::create($data);

            if (($data['status'] ?? 'diajukan') === 'diajukan') {
                $this->createApprovalLogs($cutiId);
            }

            $this->addTracking($cutiId, $data['status'] ?? 'diajukan', 'Pengajuan cuti dibuat.', Auth::id());
            $this->db->commit();

            return $cutiId;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function syncApprovalLogsForSubmitted(): array
    {
        $stmt = $this->db->query("
            SELECT c.id, c.kode_cuti
            FROM cuti c
            LEFT JOIN approval_cuti_logs l ON l.cuti_id = c.id
            WHERE c.status = 'diajukan'
            GROUP BY c.id, c.kode_cuti
            HAVING COUNT(l.id) = 0
        ");

        $errors = [];

        foreach ($stmt->fetchAll() as $row) {
            $this->db->beginTransaction();
            try {
                $this->createApprovalLogs((int)$row['id']);
                $this->db->commit();
            } catch (Throwable $exception) {
                $this->db->rollBack();
                $errors[] = $row['kode_cuti'] . ': ' . $exception->getMessage();
            }
        }

        return $errors;
    }

    public function cutiPegawaiByUser(?int $userId): ?array
    {
        if (!$userId) {
            return null;
        }

        $stmt = $this->db->prepare("
            SELECT id, nama, tipe_pegawai
            FROM pegawai
            WHERE user_id = :user_id
              AND tipe_pegawai IN ('dosen','tendik')
            ORDER BY FIELD(tipe_pegawai, 'dosen', 'tendik'), id ASC
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function hasPendingApprovalForUser(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        $stmt = $this->db->prepare("
            SELECT l.id
            FROM approval_cuti_logs l
            JOIN approval_cuti_rule_steps s ON s.id = l.step_id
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
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);

        return (bool)$stmt->fetchColumn();
    }

    public function decideApproval(int $cutiId, int $userId, string $decision, ?string $catatan = null): void
    {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            throw new RuntimeException('Keputusan approval tidak valid.');
        }

        $this->db->beginTransaction();

        try {
            $log = $this->findActionableApprovalLog($cutiId, $userId);
            if (!$log) {
                throw new RuntimeException('Tidak ada step approval yang sedang menunggu akun ini.');
            }

            $status = $decision === 'approved' ? 'approved' : 'rejected';
            $stmt = $this->db->prepare("
                UPDATE approval_cuti_logs
                SET status = :status, catatan = :catatan, approved_at = NOW()
                WHERE id = :id
            ");
            $stmt->execute([
                'status' => $status,
                'catatan' => $catatan,
                'id' => (int)$log['id'],
            ]);

            if ($decision === 'rejected') {
                $this->updateCutiStatus($cutiId, 'ditolak', $catatan, $userId);
                $this->addTracking($cutiId, 'ditolak', $catatan ?: 'Pengajuan cuti ditolak oleh ' . $log['label'] . '.', $userId);
            } else {
                $nextPending = $this->countPendingApprovals($cutiId);
                $newStatus = $nextPending > 0 ? 'disetujui_atasan' : 'disetujui_hr';
                $this->updateCutiStatus($cutiId, $newStatus, $catatan, $nextPending > 0 ? null : $userId);
                $this->addTracking($cutiId, $newStatus, $catatan ?: 'Pengajuan cuti disetujui oleh ' . $log['label'] . '.', $userId);
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function isBiroKepegawaianUser(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM pegawai pg
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN riwayat_jabatan_struktural rjs ON rjs.pegawai_id = pg.id AND rjs.status = 'active'
            LEFT JOIN jabatan_struktural jsr ON jsr.id = rjs.jabatan_struktural_id
            WHERE pg.user_id = :user_id
              AND pg.tipe_pegawai = 'tendik'
              AND (
                    LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%biro kepegawaian%'
                 OR LOWER(COALESCE(js.nama_jabatan, '')) LIKE '%kepegawaian%'
                 OR LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%biro kepegawaian%'
                 OR LOWER(COALESCE(jsr.nama_jabatan, '')) LIKE '%kepegawaian%'
              )
        ");
        $stmt->execute(['user_id' => $userId]);

        return (int)($stmt->fetch()['total'] ?? 0) > 0;
    }

    public function riwayatCutiDosen(?int $pegawaiId = null, ?string $month = null): array
    {
        $params = [];
        $where = ["pg.tipe_pegawai IN ('dosen','tendik')"];

        if ($pegawaiId) {
            $where[] = 'pg.id = :pegawai_id';
            $params['pegawai_id'] = $pegawaiId;
        }

        if ($month) {
            $where[] = "DATE_FORMAT(c.tanggal_mulai, '%Y-%m') <= :bulan AND DATE_FORMAT(c.tanggal_selesai, '%Y-%m') >= :bulan";
            $params['bulan'] = $month;
        }

        $sql = "
            SELECT
                c.*,
                pg.nama,
                pg.nip,
                pg.nidn,
                pg.tipe_pegawai,
                COALESCE(js.nama_jabatan, rjs_current.nama_jabatan) AS jabatan_struktural,
                CASE
                    WHEN pg.tipe_pegawai = 'dosen' AND (COALESCE(js.nama_jabatan, rjs_current.nama_jabatan) IS NULL OR COALESCE(js.nama_jabatan, rjs_current.nama_jabatan) = '')
                    THEN 'Dosen Biasa'
                    WHEN pg.tipe_pegawai = 'dosen'
                    THEN CONCAT('Dosen dengan Jabatan Struktural - ', COALESCE(js.nama_jabatan, rjs_current.nama_jabatan))
                    WHEN COALESCE(js.nama_jabatan, rjs_current.nama_jabatan) IS NULL OR COALESCE(js.nama_jabatan, rjs_current.nama_jabatan) = ''
                    THEN 'Tendik'
                    ELSE CONCAT('Tendik - ', COALESCE(js.nama_jabatan, rjs_current.nama_jabatan))
                END AS jabatan_dosen,
                a1.label AS approval_1,
                a1.status AS approval_1_status,
                a1.approved_at AS approval_1_tanggal,
                a2.label AS approval_2,
                a2.status AS approval_2_status,
                a2.approved_at AS approval_2_tanggal
            FROM cuti c
            JOIN pegawai pg ON pg.id = c.pegawai_id
            LEFT JOIN jabatan_struktural js ON js.id = pg.jabatan_struktural_id
            LEFT JOIN (
                SELECT r.pegawai_id, j.nama_jabatan
                FROM riwayat_jabatan_struktural r
                JOIN jabatan_struktural j ON j.id = r.jabatan_struktural_id
                WHERE r.status = 'active'
            ) rjs_current ON rjs_current.pegawai_id = pg.id
            LEFT JOIN (
                SELECT l.cuti_id, s.label, l.status, l.approved_at
                FROM approval_cuti_logs l
                JOIN approval_cuti_rule_steps s ON s.id = l.step_id
                WHERE s.urutan = 1
            ) a1 ON a1.cuti_id = c.id
            LEFT JOIN (
                SELECT l.cuti_id, s.label, l.status, l.approved_at
                FROM approval_cuti_logs l
                JOIN approval_cuti_rule_steps s ON s.id = l.step_id
                WHERE s.urutan = 2
            ) a2 ON a2.cuti_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY c.tanggal_mulai DESC, c.id DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function riwayatCutiDosenByUser(?int $userId, ?string $month = null): array
    {
        if (!$userId) {
            return [];
        }

        $stmt = $this->db->prepare("SELECT id FROM pegawai WHERE user_id = :user_id AND tipe_pegawai IN ('dosen','tendik') LIMIT 1");
        $stmt->execute(['user_id' => $userId]);
        $pegawai = $stmt->fetch();

        if (!$pegawai) {
            return [];
        }

        return $this->riwayatCutiDosen((int)$pegawai['id'], $month);
    }

    private function createApprovalLogs(int $cutiId): void
    {
        $exists = $this->db->prepare("SELECT COUNT(*) AS total FROM approval_cuti_logs WHERE cuti_id = :cuti_id");
        $exists->execute(['cuti_id' => $cutiId]);
        if ((int)($exists->fetch()['total'] ?? 0) > 0) {
            return;
        }

        $cuti = $this->findWithPegawai($cutiId);
        if (!$cuti) {
            throw new RuntimeException('Data cuti tidak ditemukan.');
        }

        $rule = $this->findApprovalRule($cuti);
        if (!$rule) {
            throw new RuntimeException('Rule approval cuti belum ditemukan untuk tipe/jabatan/unit pegawai ini.');
        }

        $steps = $this->approvalSteps((int)$rule['id']);
        if (empty($steps)) {
            throw new RuntimeException('Step approval untuk rule "' . $rule['nama_rule'] . '" belum diatur.');
        }

        $insert = $this->db->prepare("
            INSERT INTO approval_cuti_logs (cuti_id, step_id, approver_user_id, status)
            VALUES (:cuti_id, :step_id, :approver_user_id, 'pending')
        ");

        foreach ($steps as $step) {
            $approverIds = $this->resolveApproverUserIds($step);
            if (empty($approverIds)) {
                $label = $step['label'] ?: 'Approval urutan ' . $step['urutan'];
                throw new RuntimeException('User approver untuk "' . $label . '" belum ditemukan atau belum aktif.');
            }

            $insert->execute([
                'cuti_id' => $cutiId,
                'step_id' => (int)$step['id'],
                'approver_user_id' => (int)$approverIds[0],
            ]);
        }
    }

    private function findWithPegawai(int $cutiId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                c.*,
                pg.user_id AS pegawai_user_id,
                pg.tipe_pegawai,
                pg.unit_kerja_id,
                pg.jabatan_struktural_id
            FROM cuti c
            JOIN pegawai pg ON pg.id = c.pegawai_id
            WHERE c.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $cutiId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    private function findApprovalRule(array $cuti): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM approval_cuti_rules
            WHERE aktif = 'ya'
              AND tipe_pegawai = :tipe_pegawai
              AND (jabatan_struktural_id IS NULL OR jabatan_struktural_id = :jabatan_struktural_id)
              AND (unit_kerja_id IS NULL OR unit_kerja_id = :unit_kerja_id)
            ORDER BY
              CASE WHEN jabatan_struktural_id IS NULL THEN 0 ELSE 1 END DESC,
              CASE WHEN unit_kerja_id IS NULL THEN 0 ELSE 1 END DESC,
              id DESC
            LIMIT 1
        ");
        $stmt->execute([
            'tipe_pegawai' => $cuti['tipe_pegawai'],
            'jabatan_struktural_id' => $cuti['jabatan_struktural_id'] ?: null,
            'unit_kerja_id' => $cuti['unit_kerja_id'] ?: null,
        ]);
        $rule = $stmt->fetch();

        return $rule ?: null;
    }

    private function approvalSteps(int $ruleId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM approval_cuti_rule_steps
            WHERE rule_id = :rule_id
            ORDER BY urutan ASC, id ASC
        ");
        $stmt->execute(['rule_id' => $ruleId]);

        return $stmt->fetchAll();
    }

    private function resolveApproverUserIds(array $step): array
    {
        if ($step['approver_type'] === 'user') {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE id = :id AND status = 'active' LIMIT 1");
            $stmt->execute(['id' => (int)$step['approver_user_id']]);
            $user = $stmt->fetch();

            return $user ? [(int)$user['id']] : [];
        }

        if ($step['approver_type'] === 'role') {
            $stmt = $this->db->prepare("
                SELECT DISTINCT u.id
                FROM users u
                LEFT JOIN user_additional_roles uar
                    ON uar.user_id = u.id
                   AND uar.role_id = :role_id
                   AND uar.status = 'active'
                WHERE u.status = 'active'
                  AND (u.role_id = :role_id OR uar.id IS NOT NULL)
                ORDER BY u.id ASC
            ");
            $stmt->execute(['role_id' => (int)$step['approver_role_id']]);

            return array_map('intval', array_column($stmt->fetchAll(), 'id'));
        }

        $stmt = $this->db->prepare("
            SELECT DISTINCT u.id
            FROM users u
            JOIN pegawai pg ON pg.user_id = u.id
            LEFT JOIN riwayat_jabatan_struktural rjs
                ON rjs.pegawai_id = pg.id
               AND rjs.status = 'active'
            WHERE u.status = 'active'
              AND (
                    pg.jabatan_struktural_id = :jabatan_id
                 OR rjs.jabatan_struktural_id = :jabatan_id
              )
            ORDER BY u.id ASC
        ");
        $stmt->execute(['jabatan_id' => (int)$step['approver_jabatan_struktural_id']]);

        return array_map('intval', array_column($stmt->fetchAll(), 'id'));
    }

    private function findActionableApprovalLog(int $cutiId, int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                l.*,
                s.urutan,
                COALESCE(s.label, CONCAT('Approval ', s.urutan)) AS label
            FROM approval_cuti_logs l
            JOIN approval_cuti_rule_steps s ON s.id = l.step_id
            WHERE l.cuti_id = :cuti_id
              AND l.approver_user_id = :user_id
              AND l.status = 'pending'
              AND NOT EXISTS (
                    SELECT 1
                    FROM approval_cuti_logs lp
                    JOIN approval_cuti_rule_steps sp ON sp.id = lp.step_id
                    WHERE lp.cuti_id = l.cuti_id
                      AND sp.urutan < s.urutan
                      AND lp.status <> 'approved'
              )
            ORDER BY s.urutan ASC
            LIMIT 1
            FOR UPDATE
        ");
        $stmt->execute([
            'cuti_id' => $cutiId,
            'user_id' => $userId,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    private function countPendingApprovals(int $cutiId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM approval_cuti_logs
            WHERE cuti_id = :cuti_id
              AND status = 'pending'
        ");
        $stmt->execute(['cuti_id' => $cutiId]);

        return (int)($stmt->fetch()['total'] ?? 0);
    }

    private function updateCutiStatus(int $cutiId, string $status, ?string $catatan, ?int $approvedBy): void
    {
        $stmt = $this->db->prepare("
            UPDATE cuti
            SET status = :status,
                catatan = COALESCE(:catatan, catatan),
                approved_by = COALESCE(:approved_by, approved_by),
                updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            'status' => $status,
            'catatan' => $catatan,
            'approved_by' => $approvedBy,
            'id' => $cutiId,
        ]);
    }

    private function addTracking(int $cutiId, string $status, ?string $catatan, ?int $userId): void
    {
        if (!$userId) {
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO tracking_cuti (cuti_id, status, catatan, updated_by)
            VALUES (:cuti_id, :status, :catatan, :updated_by)
        ");
        $stmt->execute([
            'cuti_id' => $cutiId,
            'status' => $status,
            'catatan' => $catatan,
            'updated_by' => $userId,
        ]);
    }
}
