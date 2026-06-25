<?php

class PermissionController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.view');

        $model = new PermissionModel();

        $this->view('users/views/roles/permissions', [
            'title' => 'Permission',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'module', 'label' => 'Module'],
                ['key' => 'action', 'label' => 'Action'],
                ['key' => 'label', 'label' => 'Label'],
                ['key' => 'description', 'label' => 'Deskripsi'],
            ],
            'fields' => [
                ['name' => 'module', 'label' => 'Module', 'required' => true],
                ['name' => 'action', 'label' => 'Action', 'required' => true],
                ['name' => 'label', 'label' => 'Label', 'required' => true],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/permissions/store'),
            'updateUrl' => url('/permissions/update'),
            'deleteUrl' => url('/permissions/delete'),
            'canCreate' => Auth::can('users.create'),
            'canUpdate' => Auth::can('users.update'),
            'canDelete' => Auth::can('users.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.create');

        $this->runCrudAction(fn () => (new PermissionModel())->create($_POST), '/permissions', 'Permission berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.update');

        $this->runCrudAction(fn () => (new PermissionModel())->update((int)($_POST['id'] ?? 0), $_POST), '/permissions', 'Permission berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.delete');

        $this->runCrudAction(fn () => (new PermissionModel())->delete((int)($_POST['id'] ?? 0)), '/permissions', 'Permission berhasil dihapus.');
    }
}
