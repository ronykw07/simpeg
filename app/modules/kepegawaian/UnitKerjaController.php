<?php

class UnitKerjaController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.view');

        $model = new UnitKerjaModel();

        $this->view('kepegawaian/views/unit_kerja/index', [
            'title' => 'Unit Kerja',
            'subtitle' => 'Kelola master unit kerja kampus untuk pegawai, dosen, dan alur approval.',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nama_unit', 'label' => 'Nama Unit'],
                ['key' => 'kode_unit', 'label' => 'Kode'],
                ['key' => 'keterangan', 'label' => 'Keterangan'],
            ],
            'fields' => [
                ['name' => 'nama_unit', 'label' => 'Nama Unit', 'required' => true],
                ['name' => 'kode_unit', 'label' => 'Kode Unit'],
                ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/unit-kerja/store'),
            'updateUrl' => url('/unit-kerja/update'),
            'deleteUrl' => url('/unit-kerja/delete'),
            'canCreate' => Auth::can('pegawai.create'),
            'canUpdate' => Auth::can('pegawai.update'),
            'canDelete' => Auth::can('pegawai.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.create');

        $this->runCrudAction(fn () => (new UnitKerjaModel())->create($_POST), '/unit-kerja', 'Unit kerja berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.update');

        $this->runCrudAction(fn () => (new UnitKerjaModel())->update((int)($_POST['id'] ?? 0), $_POST), '/unit-kerja', 'Unit kerja berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.delete');

        $this->runCrudAction(fn () => (new UnitKerjaModel())->delete((int)($_POST['id'] ?? 0)), '/unit-kerja', 'Unit kerja berhasil dihapus.');
    }
}
