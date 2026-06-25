<?php

class PegawaiController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.view');

        $model = new PegawaiModel();

        $this->view('kepegawaian/views/pegawai/index', [
            'title' => 'Pegawai Tendik',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nip', 'label' => 'NIP'],
                ['key' => 'nama', 'label' => 'Nama'],
                ['key' => 'email', 'label' => 'Email'],
                ['key' => 'nama_unit', 'label' => 'Unit'],
                ['key' => 'jabatan_struktural', 'label' => 'Jabatan'],
                ['key' => 'status_kepegawaian', 'label' => 'Status'],
            ],
            'fields' => $this->fields(),
            'createUrl' => url('/pegawai/store'),
            'updateUrl' => url('/pegawai/update'),
            'deleteUrl' => url('/pegawai/delete'),
            'canCreate' => Auth::can('pegawai.create'),
            'canUpdate' => Auth::can('pegawai.update'),
            'canDelete' => Auth::can('pegawai.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.create');

        $this->runCrudAction(fn () => (new PegawaiModel())->create($_POST), '/pegawai', 'Pegawai berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.update');

        $this->runCrudAction(fn () => (new PegawaiModel())->update((int)($_POST['id'] ?? 0), $_POST), '/pegawai', 'Pegawai berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.delete');

        $this->runCrudAction(fn () => (new PegawaiModel())->delete((int)($_POST['id'] ?? 0)), '/pegawai', 'Pegawai berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'user_id', 'label' => 'Akun User', 'type' => 'select', 'options' => $this->options("SELECT id, CONCAT(name, ' - ', email) AS label FROM users ORDER BY name")],
            ['name' => 'nip', 'label' => 'NIP'],
            ['name' => 'nama', 'label' => 'Nama', 'required' => true],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ['name' => 'no_hp', 'label' => 'No HP'],
            ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
            ['name' => 'tempat_lahir', 'label' => 'Tempat Lahir'],
            ['name' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'type' => 'date'],
            ['name' => 'unit_kerja_id', 'label' => 'Unit Kerja', 'type' => 'select', 'options' => $this->options("SELECT id, nama_unit AS label FROM unit_kerja ORDER BY nama_unit")],
            ['name' => 'jabatan_struktural_id', 'label' => 'Jabatan Struktural', 'type' => 'select', 'options' => $this->options("SELECT id, nama_jabatan AS label FROM jabatan_struktural ORDER BY nama_jabatan")],
            ['name' => 'status_kepegawaian', 'label' => 'Status Kepegawaian', 'type' => 'select', 'required' => true, 'options' => ['tetap' => 'Tetap', 'kontrak' => 'Kontrak', 'honorer' => 'Honorer', 'magang' => 'Magang']],
            ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'col' => 'col-md-12'],
        ];
    }
}
