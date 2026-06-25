<?php

class SertifikasiDosenController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.view');

        $model = new SertifikasiDosenModel();

        $this->view('kepegawaian/views/sertifikasi_dosen/index', [
            'title' => 'Sertifikasi & Pelatihan Dosen',
            'items' => $model->all(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'dosen', 'label' => 'Dosen'],
                ['key' => 'jenis', 'label' => 'Jenis'],
                ['key' => 'nama_kegiatan', 'label' => 'Kegiatan'],
                ['key' => 'penyelenggara', 'label' => 'Penyelenggara'],
                ['key' => 'nomor_sertifikat', 'label' => 'No Sertifikat'],
            ],
            'fields' => $this->fields(),
            'createUrl' => url('/sertifikasi-dosen/store'),
            'updateUrl' => url('/sertifikasi-dosen/update'),
            'deleteUrl' => url('/sertifikasi-dosen/delete'),
            'canCreate' => Auth::can('jafung.create'),
            'canUpdate' => Auth::can('jafung.verify'),
            'canDelete' => Auth::can('jafung.verify'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.create');

        $this->runCrudAction(fn () => (new SertifikasiDosenModel())->create($_POST), '/sertifikasi-dosen', 'Sertifikasi/pelatihan berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.verify');

        $this->runCrudAction(fn () => (new SertifikasiDosenModel())->update((int)($_POST['id'] ?? 0), $_POST), '/sertifikasi-dosen', 'Sertifikasi/pelatihan berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('jafung.verify');

        $this->runCrudAction(fn () => (new SertifikasiDosenModel())->delete((int)($_POST['id'] ?? 0)), '/sertifikasi-dosen', 'Sertifikasi/pelatihan berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'dosen_id', 'label' => 'Dosen', 'type' => 'select', 'required' => true, 'options' => $this->options("SELECT id, CONCAT(nama, ' - ', COALESCE(nidn, '-')) AS label FROM pegawai WHERE tipe_pegawai = 'dosen' ORDER BY nama")],
            ['name' => 'jenis', 'label' => 'Jenis', 'type' => 'select', 'required' => true, 'options' => ['sertifikasi' => 'Sertifikasi', 'pelatihan' => 'Pelatihan']],
            ['name' => 'nama_kegiatan', 'label' => 'Nama Kegiatan', 'required' => true],
            ['name' => 'penyelenggara', 'label' => 'Penyelenggara'],
            ['name' => 'nomor_sertifikat', 'label' => 'Nomor Sertifikat'],
            ['name' => 'tanggal_mulai', 'label' => 'Tanggal Mulai', 'type' => 'date'],
            ['name' => 'tanggal_selesai', 'label' => 'Tanggal Selesai', 'type' => 'date'],
            ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'col' => 'col-md-12'],
        ];
    }
}
