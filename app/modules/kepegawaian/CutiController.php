<?php

class CutiController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $model = new CutiModel();
        if (!self::canAccessCutiMenu($model)) {
            http_response_code(403);
            require APP_PATH . '/views/errors/403.php';
            exit;
        }

        $syncErrors = $model->syncApprovalLogsForSubmitted();
        if (!empty($syncErrors)) {
            flash('error', 'Beberapa pengajuan cuti belum bisa dibuatkan approval: ' . implode(' | ', $syncErrors));
        }

        $canManageAll = $this->canManageAllCuti();
        $pegawaiProfile = $model->cutiPegawaiByUser(Auth::id());
        $canCreate = $this->canCreateCuti($model);
        $canApprove = self::canApproveCuti($model);

        $this->view('kepegawaian/views/cuti/index', [
            'title' => 'Pengajuan Cuti',
            'items' => $model->all(Auth::id(), $canManageAll),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'kode_cuti', 'label' => 'Kode'],
                ['key' => 'nama', 'label' => 'Pegawai'],
                ['key' => 'jenis_cuti', 'label' => 'Jenis'],
                ['key' => 'tanggal_mulai', 'label' => 'Mulai'],
                ['key' => 'tanggal_selesai', 'label' => 'Selesai'],
                ['key' => 'jumlah_hari', 'label' => 'Hari'],
                [
                    'key' => 'status',
                    'label' => 'Status',
                    'render' => static fn (array $item): string => CutiController::statusBadge($item['status'] ?? ''),
                ],
                [
                    'key' => 'approval_progress',
                    'label' => 'Approval Saat Ini',
                    'render' => static fn (array $item): string => CutiController::approvalProgress($item),
                ],
            ],
            'fields' => $this->fields($canManageAll, $pegawaiProfile),
            'createUrl' => url('/cuti/store'),
            'updateUrl' => url('/cuti/update'),
            'deleteUrl' => url('/cuti/delete'),
            'canCreate' => $canCreate,
            'canUpdate' => $canManageAll && $canApprove,
            'canDelete' => $canManageAll && $canApprove,
            'customActions' => static fn (array $item): string => CutiController::approvalActions($item),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $model = new CutiModel();
        if (!$this->canCreateCuti($model)) {
            http_response_code(403);
            require APP_PATH . '/views/errors/403.php';
            exit;
        }

        $this->runCrudAction(function () use ($model) {
            $data = $_POST;
            if (!$this->canManageAllCuti()) {
                $data['pegawai_id'] = $this->currentPegawaiId();
                $data['status'] = 'diajukan';
            }

            $model->create($data);
        }, '/cuti', 'Cuti berhasil diajukan dan workflow approval dibuat.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('cuti.approve');

        $this->runCrudAction(fn () => (new CutiModel())->update((int)($_POST['id'] ?? 0), $_POST), '/cuti', 'Cuti berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('cuti.approve');

        $this->runCrudAction(fn () => (new CutiModel())->delete((int)($_POST['id'] ?? 0)), '/cuti', 'Cuti berhasil dihapus.');
    }

    public function approve(): void
    {
        $this->approvalAction('approved', 'Cuti berhasil disetujui.');
    }

    public function reject(): void
    {
        $this->approvalAction('rejected', 'Cuti berhasil ditolak.');
    }

    private function fields(bool $canManageAll, ?array $pegawaiProfile = null): array
    {
        $pegawaiOptionsSql = $canManageAll
            ? "SELECT id, CONCAT(nama, ' - ', tipe_pegawai) AS label FROM pegawai ORDER BY nama"
            : "SELECT id, CONCAT(nama, ' - ', tipe_pegawai) AS label FROM pegawai WHERE user_id = " . (int)Auth::id() . " ORDER BY nama";

        $fields = [
            ['name' => 'kode_cuti', 'label' => 'Kode Cuti', 'placeholder' => 'Otomatis jika kosong'],
        ];

        if ($canManageAll) {
            $fields[] = ['name' => 'pegawai_id', 'label' => 'Pegawai', 'type' => 'select', 'required' => true, 'options' => $this->options($pegawaiOptionsSql)];
        } else {
            $fields[] = ['name' => 'pegawai_id', 'type' => 'hidden', 'default' => (int)($pegawaiProfile['id'] ?? 0), 'col' => 'd-none'];
        }

        $fields = array_merge($fields, [
            ['name' => 'jenis_cuti', 'label' => 'Jenis Cuti', 'type' => 'select', 'required' => true, 'options' => ['tahunan' => 'Tahunan', 'sakit' => 'Sakit', 'melahirkan' => 'Melahirkan', 'penting' => 'Penting', 'besar' => 'Besar', 'lainnya' => 'Lainnya']],
            ['name' => 'tanggal_mulai', 'label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true],
            ['name' => 'tanggal_selesai', 'label' => 'Tanggal Selesai', 'type' => 'date', 'required' => true],
            ['name' => 'jumlah_hari', 'label' => 'Jumlah Hari', 'type' => 'number', 'required' => true, 'min' => 1],
        ]);

        if ($canManageAll) {
            $fields[] = ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['diajukan' => 'Diajukan', 'disetujui_atasan' => 'Disetujui Atasan', 'disetujui_hr' => 'Disetujui HR', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan']];
        } else {
            $fields[] = ['name' => 'status', 'type' => 'hidden', 'default' => 'diajukan', 'col' => 'd-none'];
        }

        $fields[] = ['name' => 'alasan', 'label' => 'Alasan', 'type' => 'textarea', 'required' => true, 'col' => 'col-md-12'];
        $fields[] = ['name' => 'catatan', 'label' => 'Catatan', 'type' => 'textarea', 'col' => 'col-md-12'];

        return $fields;
    }

    private function approvalAction(string $decision, string $successMessage): void
    {
        Auth::requireLogin();
        $model = new CutiModel();
        if (!self::canApproveCuti($model)) {
            http_response_code(403);
            require APP_PATH . '/views/errors/403.php';
            exit;
        }
        verify_csrf();

        try {
            $model->decideApproval((int)($_POST['id'] ?? 0), (int)Auth::id(), $decision, $_POST['catatan'] ?? null);
            flash('success', $successMessage);
        } catch (Throwable $exception) {
            flash('error', APP_DEBUG ? $exception->getMessage() : 'Approval cuti gagal diproses.');
        }

        $this->redirect('/cuti');
    }

    private function canManageAllCuti(): bool
    {
        return Auth::hasRole(['super_admin', 'admin_kepegawaian', 'kepala_kepegawaian']);
    }

    public static function canAccessCutiMenu(?CutiModel $model = null): bool
    {
        if (!Auth::check() || Auth::hasRole('mahasiswa')) {
            return false;
        }

        $model ??= new CutiModel();
        return Auth::can('cuti.view')
            || self::canCreateCutiStatic($model)
            || self::canApproveCuti($model);
    }

    public static function canApproveCuti(?CutiModel $model = null): bool
    {
        if (!Auth::check() || Auth::hasRole('mahasiswa')) {
            return false;
        }

        $model ??= new CutiModel();
        return Auth::can('cuti.approve') || $model->hasPendingApprovalForUser(Auth::id());
    }

    private function canCreateCuti(?CutiModel $model = null): bool
    {
        return self::canCreateCutiStatic($model);
    }

    private static function canCreateCutiStatic(?CutiModel $model = null): bool
    {
        if (!Auth::check() || Auth::hasRole('mahasiswa')) {
            return false;
        }

        if (Auth::hasRole(['super_admin', 'admin_kepegawaian', 'kepala_kepegawaian'])) {
            return true;
        }

        $model ??= new CutiModel();
        return $model->cutiPegawaiByUser(Auth::id()) !== null;
    }

    private function currentPegawaiId(): int
    {
        $pegawai = (new CutiModel())->cutiPegawaiByUser(Auth::id());

        if (!$pegawai) {
            throw new RuntimeException('Akun ini belum terhubung dengan data pegawai/dosen.');
        }

        return (int)$pegawai['id'];
    }

    public static function statusBadge(string $status): string
    {
        $labels = [
            'diajukan' => 'Diajukan',
            'disetujui_atasan' => 'Disetujui Atasan',
            'disetujui_hr' => 'Disetujui Final',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];
        $classes = [
            'diajukan' => 'warning',
            'disetujui_atasan' => 'info',
            'disetujui_hr' => 'success',
            'ditolak' => 'danger',
            'dibatalkan' => 'secondary',
        ];

        $class = $classes[$status] ?? 'secondary';
        return '<span class="badge bg-' . e($class) . '">' . e($labels[$status] ?? $status) . '</span>';
    }

    public static function approvalProgress(array $item): string
    {
        if ((int)($item['approval_total'] ?? 0) === 0) {
            return '<span class="text-muted">Belum ada workflow</span>';
        }

        if (in_array($item['status'] ?? '', ['disetujui_hr', 'ditolak', 'dibatalkan'], true)) {
            return '<span class="text-muted">Selesai</span>';
        }

        $progress = (int)($item['approval_approved'] ?? 0) . '/' . (int)($item['approval_total'] ?? 0);
        $current = $item['current_approval_label'] ?? 'Menunggu approval';
        $approver = $item['current_approval_user'] ?? '-';
        $prefix = !empty($item['can_approve']) ? '<span class="badge bg-primary me-1">Menunggu Anda</span> ' : '';

        return $prefix . e($progress . ' - ' . $current . ' (' . $approver . ')');
    }

    public static function approvalActions(array $item): string
    {
        if (empty($item['can_approve'])) {
            return '';
        }

        ob_start();
        ?>
        <form class="d-inline" method="post" action="<?= e(url('/cuti/approve')) ?>" onsubmit="return confirm('Setujui pengajuan cuti ini?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($item['id']) ?>">
            <button class="btn btn-success btn-sm" type="submit">Setujui</button>
        </form>
        <form class="d-inline" method="post" action="<?= e(url('/cuti/reject')) ?>" onsubmit="return confirm('Tolak pengajuan cuti ini?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($item['id']) ?>">
            <button class="btn btn-danger btn-sm" type="submit">Tolak</button>
        </form>
        <?php
        return trim(ob_get_clean());
    }
}
