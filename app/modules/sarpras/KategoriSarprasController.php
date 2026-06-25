<?php

class KategoriSarprasController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('sarpras.view');

        $model = new KategoriSarprasModel();

        $this->view('sarpras/views/kategori/index', [
            'title' => 'Kategori Sarpras',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nama_kategori', 'label' => 'Kategori'],
                ['key' => 'deskripsi', 'label' => 'Deskripsi'],
            ],
            'fields' => [
                ['name' => 'nama_kategori', 'label' => 'Nama Kategori', 'required' => true],
                ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/kategori-sarpras/store'),
            'updateUrl' => url('/kategori-sarpras/update'),
            'deleteUrl' => url('/kategori-sarpras/delete'),
            'canCreate' => Auth::can('sarpras.create'),
            'canUpdate' => Auth::can('sarpras.update'),
            'canDelete' => Auth::can('sarpras.update'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('sarpras.create');

        $this->runCrudAction(fn () => (new KategoriSarprasModel())->create($_POST), '/kategori-sarpras', 'Kategori berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('sarpras.update');

        $this->runCrudAction(fn () => (new KategoriSarprasModel())->update((int)($_POST['id'] ?? 0), $_POST), '/kategori-sarpras', 'Kategori berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('sarpras.update');

        $this->runCrudAction(fn () => (new KategoriSarprasModel())->delete((int)($_POST['id'] ?? 0)), '/kategori-sarpras', 'Kategori berhasil dihapus.');
    }
}
