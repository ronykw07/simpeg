<?php

class PengajuanJafungController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.view');

        $model = new PengajuanJafungModel();

        $this->view('kepegawaian/views/pengajuan_jafung/index', [
            'title' => 'Approval Jafung Biro Kepegawaian',
            'subtitle' => 'Validasi kelengkapan pengajuan, beri catatan revisi, dan putuskan status akhir kenaikan jabatan fungsional dosen.',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'kode_pengajuan', 'label' => 'Kode'],
                ['key' => 'dosen', 'label' => 'Dosen'],
                ['key' => 'jafung_saat_ini', 'label' => 'Jafung Saat Ini'],
                ['key' => 'tujuan', 'label' => 'Tujuan'],
                ['key' => 'angka_kredit_diajukan', 'label' => 'AK'],
                [
                    'key' => 'status_label',
                    'label' => 'Status',
                    'render' => static fn ($item) => '<span class="badge bg-' . e($item['status_badge'] ?? 'secondary') . '">' . e($item['status_label'] ?? '-') . '</span>',
                ],
                ['key' => 'catatan', 'label' => 'Catatan'],
            ],
            'fields' => $this->biroFields(),
            'createUrl' => url('/pengajuan-jafung/store'),
            'updateUrl' => url('/pengajuan-jafung/update'),
            'deleteUrl' => url('/pengajuan-jafung/delete'),
            'canCreate' => Auth::can('jafung.verify'),
            'canUpdate' => Auth::can('jafung.verify'),
            'canDelete' => Auth::can('jafung.verify'),
        ]);
    }

    public function saya(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.create');

        $model = new PengajuanJafungModel();
        $items = $model->allForDosen((int)Auth::id());
        $trackingMap = [];
        foreach ($items as $item) {
            $trackingMap[(int)$item['id']] = $model->tracking((int)$item['id']);
        }

        $this->view('kepegawaian/views/pengajuan_jafung/saya', [
            'title' => 'Jafung Saya',
            'items' => $items,
            'trackingMap' => $trackingMap,
            'dosen' => $model->currentDosenByUser((int)Auth::id()),
            'jafungLevels' => $model->jafungLevels(),
            'levels' => $this->options("SELECT id, nama_jabatan AS label FROM jabatan_fungsional ORDER BY urutan"),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (Auth::can('jafung.verify') && !Auth::hasRole('dosen')) {
            $this->runCrudAction(fn () => (new PengajuanJafungModel())->create($_POST), '/pengajuan-jafung', 'Pengajuan jafung berhasil ditambahkan.');
            return;
        }

        Auth::requirePermission('jafung.create');
        $this->runCrudAction(fn () => (new PengajuanJafungModel())->createForDosen((int)Auth::id(), $_POST), '/jafung-saya', 'Pengajuan jafung berhasil disimpan.');
    }

    public function update(): void
    {
        Auth::requireLogin();

        if (Auth::can('jafung.verify') && !Auth::hasRole('dosen')) {
            $this->runCrudAction(fn () => (new PengajuanJafungModel())->updateByBiro((int)($_POST['id'] ?? 0), $_POST), '/pengajuan-jafung', 'Status pengajuan jafung berhasil diperbarui.');
            return;
        }

        Auth::requirePermission('jafung.create');
        $this->runCrudAction(fn () => (new PengajuanJafungModel())->updateForDosen((int)($_POST['id'] ?? 0), (int)Auth::id(), $_POST), '/jafung-saya', 'Pengajuan jafung berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.verify');

        $this->runCrudAction(fn () => (new PengajuanJafungModel())->deleteWithTracking((int)($_POST['id'] ?? 0)), '/pengajuan-jafung', 'Pengajuan jafung dan tracking terkait berhasil dihapus.');
    }

    private function biroFields(): array
    {
        return [
            ['name' => 'kode_pengajuan', 'label' => 'Kode Pengajuan', 'placeholder' => 'Otomatis jika kosong'],
            ['name' => 'dosen_id', 'label' => 'Dosen', 'type' => 'select', 'required' => true, 'options' => $this->options("SELECT id, CONCAT(nama, ' - ', COALESCE(nidn, '-')) AS label FROM pegawai WHERE tipe_pegawai = 'dosen' ORDER BY nama")],
            ['name' => 'jabatan_fungsional_tujuan_id', 'label' => 'Jabatan Tujuan', 'type' => 'select', 'required' => true, 'options' => $this->options("SELECT id, nama_jabatan AS label FROM jabatan_fungsional ORDER BY urutan")],
            ['name' => 'angka_kredit_diajukan', 'label' => 'Angka Kredit', 'type' => 'number', 'step' => '0.01', 'required' => true],
            ['name' => 'status', 'label' => 'Status Approval Biro', 'type' => 'select', 'required' => true, 'options' => PengajuanJafungModel::STATUS_LABELS],
            ['name' => 'tanggal_pengajuan', 'label' => 'Tanggal Pengajuan', 'type' => 'date'],
            ['name' => 'tanggal_selesai', 'label' => 'Tanggal Selesai', 'type' => 'date'],
            ['name' => 'catatan', 'label' => 'Catatan / Alasan Revisi', 'type' => 'textarea', 'col' => 'col-md-12'],
        ];
    }
}
