<?php

class SettingController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.view');

        $model = new SettingModel();

        $this->view('settings/views/index', [
            'title' => 'Pengaturan Sistem',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'setting_key', 'label' => 'Key'],
                ['key' => 'setting_value', 'label' => 'Value'],
            ],
            'fields' => [
                ['name' => 'setting_key', 'label' => 'Key', 'required' => true],
                ['name' => 'setting_value', 'label' => 'Value', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/settings/store'),
            'updateUrl' => url('/settings/update'),
            'deleteUrl' => url('/settings/delete'),
            'canCreate' => Auth::can('settings.update'),
            'canUpdate' => Auth::can('settings.update'),
            'canDelete' => Auth::can('settings.update'),
            'settingsLinks' => $this->settingsLinks(),
        ]);
    }

    private function settingsLinks(): array
    {
        return [
            ['label' => 'Unit Kerja', 'url' => url('/unit-kerja')],
            ['label' => 'Unit Mahasiswa', 'url' => url('/unit-mahasiswa')],
            ['label' => 'Role Permission Builder', 'url' => url('/role-permissions')],
            ['label' => 'Permission Jabatan', 'url' => url('/jabatan-permissions')],
            ['label' => 'Role Tambahan User', 'url' => url('/user-additional-roles')],
            ['label' => 'Workflow Approval Cuti', 'url' => url('/approval-workflow-builder')],
            ['label' => 'Setting Approval Cuti', 'url' => url('/setting-approval-cuti')],
            ['label' => 'Setting Notifikasi Jafung', 'url' => url('/setting-notifikasi-jafung')],
            ['label' => 'Setting Periode Litabmas', 'url' => url('/litabmas/lppm/pengaturan')],
        ];
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.update');

        $this->runCrudAction(fn () => (new SettingModel())->create($_POST), '/settings', 'Pengaturan berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.update');

        $this->runCrudAction(fn () => (new SettingModel())->update((int)($_POST['id'] ?? 0), $_POST), '/settings', 'Pengaturan berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.update');

        $this->runCrudAction(fn () => (new SettingModel())->delete((int)($_POST['id'] ?? 0)), '/settings', 'Pengaturan berhasil dihapus.');
    }
}
