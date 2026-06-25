<?php

class UnitMahasiswaController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.verify');

        $model = new UnitMahasiswaModel();

        $this->view('proposal/views/unit_mahasiswa/index', [
            'title' => 'Unit Mahasiswa',
            'subtitle' => 'Mapping satu akun mahasiswa ke satu unit kemahasiswaan.',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nama_unit', 'label' => 'Unit'],
                ['key' => 'jenis_unit', 'label' => 'Jenis'],
                ['key' => 'akun_user', 'label' => 'Akun Mahasiswa'],
                ['key' => 'pembina', 'label' => 'Pembina'],
                ['key' => 'ketua', 'label' => 'Ketua'],
                ['key' => 'status', 'label' => 'Status'],
            ],
            'fields' => [
                ['name' => 'user_id', 'label' => 'Akun Mahasiswa', 'type' => 'select', 'required' => true, 'options' => $this->options("SELECT u.id, CONCAT(u.name, ' - ', u.email) AS label FROM users u JOIN roles r ON r.id = u.role_id WHERE r.slug = 'mahasiswa' AND u.status = 'active' ORDER BY u.name")],
                ['name' => 'nama_unit', 'label' => 'Nama Unit', 'required' => true],
                ['name' => 'jenis_unit', 'label' => 'Jenis Unit', 'type' => 'select', 'required' => true, 'options' => ['ormawa' => 'Ormawa', 'ukm' => 'UKM', 'himpunan' => 'Himpunan', 'komunitas' => 'Komunitas']],
                ['name' => 'pembina', 'label' => 'Pembina'],
                ['name' => 'ketua', 'label' => 'Ketua'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                ['name' => 'no_hp', 'label' => 'No HP'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
            'createUrl' => url('/unit-mahasiswa/store'),
            'updateUrl' => url('/unit-mahasiswa/update'),
            'deleteUrl' => url('/unit-mahasiswa/delete'),
            'canCreate' => Auth::can('proposal.verify'),
            'canUpdate' => Auth::can('proposal.verify'),
            'canDelete' => Auth::can('proposal.verify'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.verify');

        $this->runCrudAction(fn () => (new UnitMahasiswaModel())->create($_POST), '/unit-mahasiswa', 'Unit mahasiswa berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.verify');

        $this->runCrudAction(fn () => (new UnitMahasiswaModel())->update((int)($_POST['id'] ?? 0), $_POST), '/unit-mahasiswa', 'Unit mahasiswa berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.verify');

        $this->runCrudAction(fn () => (new UnitMahasiswaModel())->delete((int)($_POST['id'] ?? 0)), '/unit-mahasiswa', 'Unit mahasiswa berhasil dihapus.');
    }
}
