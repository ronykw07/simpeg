<?php

class RoleController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.view');

        $model = new RoleModel();

        $this->view('users/views/roles/index', [
            'title' => 'Manajemen Role',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'slug', 'label' => 'Slug'],
                ['key' => 'description', 'label' => 'Deskripsi'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'required' => true],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/roles/store'),
            'updateUrl' => url('/roles/update'),
            'deleteUrl' => url('/roles/delete'),
            'canCreate' => Auth::can('users.create'),
            'canUpdate' => Auth::can('users.update'),
            'canDelete' => Auth::can('users.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.create');

        $this->runCrudAction(fn () => (new RoleModel())->create($_POST), '/roles', 'Role berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.update');

        $this->runCrudAction(fn () => (new RoleModel())->update((int)($_POST['id'] ?? 0), $_POST), '/roles', 'Role berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.delete');

        $this->runCrudAction(fn () => (new RoleModel())->delete((int)($_POST['id'] ?? 0)), '/roles', 'Role berhasil dihapus.');
    }
}
