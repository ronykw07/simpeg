<?php

class JabatanStrukturalController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.view');

        $model = new JabatanStrukturalModel();

        $this->view('kepegawaian/views/jabatan_struktural/index', [
            'title' => 'Jabatan Struktural',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nama_jabatan', 'label' => 'Nama Jabatan'],
                ['key' => 'level_jabatan', 'label' => 'Level'],
                ['key' => 'keterangan', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['name' => 'nama_jabatan', 'label' => 'Nama Jabatan', 'required' => true],
                ['name' => 'level_jabatan', 'label' => 'Level'],
                ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/jabatan-struktural/store'),
            'updateUrl' => url('/jabatan-struktural/update'),
            'deleteUrl' => url('/jabatan-struktural/delete'),
            'canCreate' => Auth::can('pegawai.create'),
            'canUpdate' => Auth::can('pegawai.update'),
            'canDelete' => Auth::can('pegawai.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.create');

        $this->runCrudAction(fn () => (new JabatanStrukturalModel())->create($_POST), '/jabatan-struktural', 'Jabatan struktural berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.update');

        $this->runCrudAction(fn () => (new JabatanStrukturalModel())->update((int)($_POST['id'] ?? 0), $_POST), '/jabatan-struktural', 'Jabatan struktural berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.delete');

        $this->runCrudAction(fn () => (new JabatanStrukturalModel())->delete((int)($_POST['id'] ?? 0)), '/jabatan-struktural', 'Jabatan struktural berhasil dihapus.');
    }
}
