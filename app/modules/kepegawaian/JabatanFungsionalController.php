<?php

class JabatanFungsionalController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.view');

        $model = new JabatanFungsionalModel();

        $this->view('kepegawaian/views/jabatan_fungsional/index', [
            'title' => 'Jabatan Fungsional',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nama_jabatan', 'label' => 'Nama Jabatan'],
                ['key' => 'angka_kredit_min', 'label' => 'AK Min'],
                ['key' => 'angka_kredit_max', 'label' => 'AK Max'],
                ['key' => 'urutan', 'label' => 'Urutan'],
            ],
            'fields' => [
                ['name' => 'nama_jabatan', 'label' => 'Nama Jabatan', 'required' => true],
                ['name' => 'angka_kredit_min', 'label' => 'AK Min', 'type' => 'number', 'step' => '0.01', 'required' => true],
                ['name' => 'angka_kredit_max', 'label' => 'AK Max', 'type' => 'number', 'step' => '0.01'],
                ['name' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'required' => true],
                ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/jabatan-fungsional/store'),
            'updateUrl' => url('/jabatan-fungsional/update'),
            'deleteUrl' => url('/jabatan-fungsional/delete'),
            'canCreate' => Auth::can('pegawai.create'),
            'canUpdate' => Auth::can('pegawai.update'),
            'canDelete' => Auth::can('pegawai.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.create');

        $this->runCrudAction(fn () => (new JabatanFungsionalModel())->create($_POST), '/jabatan-fungsional', 'Jabatan fungsional berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.update');

        $this->runCrudAction(fn () => (new JabatanFungsionalModel())->update((int)($_POST['id'] ?? 0), $_POST), '/jabatan-fungsional', 'Jabatan fungsional berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.delete');

        $this->runCrudAction(fn () => (new JabatanFungsionalModel())->delete((int)($_POST['id'] ?? 0)), '/jabatan-fungsional', 'Jabatan fungsional berhasil dihapus.');
    }
}
