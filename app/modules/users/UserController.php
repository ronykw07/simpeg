<?php

class UserController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.view');

        $model = new UserModel();

        $this->view('users/views/users/index', [
            'title' => 'Manajemen User',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'email', 'label' => 'Email'],
                ['key' => 'role', 'label' => 'Role'],
                ['key' => 'status', 'label' => 'Status'],
            ],
            'fields' => $this->fields(),
            'createUrl' => url('/users/store'),
            'updateUrl' => url('/users/update'),
            'deleteUrl' => url('/users/delete'),
            'canCreate' => Auth::can('users.create'),
            'canUpdate' => Auth::can('users.update'),
            'canDelete' => Auth::can('users.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.create');

        $this->runCrudAction(fn () => (new UserModel())->create($_POST), '/users', 'User berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.update');

        $this->runCrudAction(fn () => (new UserModel())->update((int)($_POST['id'] ?? 0), $_POST), '/users', 'User berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('users.delete');

        $this->runCrudAction(function () {
            $id = (int)($_POST['id'] ?? 0);
            if ($id === Auth::id()) {
                throw new RuntimeException('User yang sedang login tidak dapat dihapus.');
            }
            (new UserModel())->delete($id);
        }, '/users', 'User berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama', 'required' => true],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true],
            ['name' => 'role_id', 'label' => 'Role', 'type' => 'select', 'required' => true, 'options' => $this->options("SELECT id, name AS label FROM roles ORDER BY name")],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
        ];
    }
}
