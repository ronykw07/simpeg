<?php

class DosenController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.view');

        $model = new DosenModel();

        $this->view('kepegawaian/views/dosen/index', [
            'title' => 'Data Dosen',
            'items' => $model->all(),
            'jafungLevels' => $model->jafungLevels(),
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'nip', 'label' => 'NIP'],
                ['key' => 'nidn', 'label' => 'NIDN'],
                ['key' => 'nama', 'label' => 'Nama'],
                ['key' => 'email', 'label' => 'Email'],
                ['key' => 'jabatan_fungsional', 'label' => 'Jafung Saat Ini'],
                [
                    'key' => 'jafung_tracking',
                    'label' => 'Tracking Kenaikan Jafung',
                    'render' => static function (array $item, int $index, array $context = []): string {
                        $levels = $context['jafungLevels'] ?? [];
                        if (empty($levels)) {
                            return '<span class="text-muted">Data jenjang jafung belum tersedia.</span>';
                        }

                        $currentId = (int)($item['jabatan_fungsional_id'] ?? 0);
                        $currentOrder = null;
                        $nextLevel = null;

                        foreach ($levels as $level) {
                            if ((int)$level['id'] === $currentId) {
                                $currentOrder = (int)($level['urutan'] ?? 0);
                                break;
                            }
                        }

                        if ($currentOrder !== null) {
                            foreach ($levels as $level) {
                                if ((int)($level['urutan'] ?? 0) > $currentOrder) {
                                    $nextLevel = $level;
                                    break;
                                }
                            }
                        }

                        ob_start();
                        ?>
                        <div class="jafung-ladder">
                            <?php foreach ($levels as $level): ?>
                                <?php
                                $levelId = (int)($level['id'] ?? 0);
                                $levelOrder = (int)($level['urutan'] ?? 0);
                                $isCurrent = $currentId > 0 && $levelId === $currentId;
                                $isPassed = $currentOrder !== null && $levelOrder < $currentOrder;
                                $akMax = $level['angka_kredit_max'] ?? null;
                                $akText = number_format((float)($level['angka_kredit_min'] ?? 0), 0, ',', '.');
                                $akText .= $akMax === null || $akMax === '' ? '+' : ' - ' . number_format((float)$akMax, 0, ',', '.');
                                ?>
                                <div class="jafung-step <?= $isCurrent ? 'is-current' : ($isPassed ? 'is-passed' : '') ?>" title="<?= e($level['keterangan'] ?? '') ?>">
                                    <span class="jafung-step-dot"><i class="fas fa-<?= $isCurrent ? 'flag' : ($isPassed ? 'check' : 'arrow-up') ?>"></i></span>
                                    <span class="jafung-step-name"><?= e($level['nama_jabatan'] ?? '-') ?></span>
                                    <span class="jafung-step-ak">AK <?= e($akText) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="jafung-note">
                            <strong>Status:</strong> <?= e($item['jabatan_fungsional'] ?? 'Belum ada jafung') ?>
                            <?php if (!empty($item['jafung_keterangan'])): ?>
                                <span class="text-muted">- <?= e($item['jafung_keterangan']) ?></span>
                            <?php endif; ?>
                            <?php if ($nextLevel): ?>
                                <br><span class="text-muted">Target berikutnya: <?= e($nextLevel['nama_jabatan']) ?>.</span>
                            <?php else: ?>
                                <br><span class="text-muted">Sudah berada pada jenjang tertinggi atau belum ada target berikutnya.</span>
                            <?php endif; ?>
                        </div>
                        <?php
                        return trim(ob_get_clean());
                    },
                ],
                ['key' => 'status_kepegawaian', 'label' => 'Status'],
            ],
            'fields' => $this->fields(),
            'createUrl' => url('/dosen/store'),
            'updateUrl' => url('/dosen/update'),
            'deleteUrl' => url('/dosen/delete'),
            'canCreate' => Auth::can('pegawai.create'),
            'canUpdate' => Auth::can('pegawai.update'),
            'canDelete' => Auth::can('pegawai.delete'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.create');

        $this->runCrudAction(fn () => (new DosenModel())->create($_POST), '/dosen', 'Dosen berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.update');

        $this->runCrudAction(fn () => (new DosenModel())->update((int)($_POST['id'] ?? 0), $_POST), '/dosen', 'Dosen berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('pegawai.delete');

        $this->runCrudAction(fn () => (new DosenModel())->delete((int)($_POST['id'] ?? 0)), '/dosen', 'Dosen berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'user_id', 'label' => 'Akun User', 'type' => 'select', 'options' => $this->options("SELECT id, CONCAT(name, ' - ', email) AS label FROM users ORDER BY name")],
            ['name' => 'nip', 'label' => 'NIP'],
            ['name' => 'nidn', 'label' => 'NIDN'],
            ['name' => 'nama', 'label' => 'Nama', 'required' => true],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ['name' => 'no_hp', 'label' => 'No HP'],
            ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
            ['name' => 'tempat_lahir', 'label' => 'Tempat Lahir'],
            ['name' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'type' => 'date'],
            ['name' => 'unit_kerja_id', 'label' => 'Unit Kerja', 'type' => 'select', 'options' => $this->options("SELECT id, nama_unit AS label FROM unit_kerja ORDER BY nama_unit")],
            ['name' => 'jabatan_struktural_id', 'label' => 'Jabatan Struktural', 'type' => 'select', 'options' => $this->options("SELECT id, nama_jabatan AS label FROM jabatan_struktural ORDER BY nama_jabatan")],
            ['name' => 'jabatan_fungsional_id', 'label' => 'Jabatan Fungsional', 'type' => 'select', 'options' => $this->options("SELECT id, nama_jabatan AS label FROM jabatan_fungsional ORDER BY urutan")],
            ['name' => 'status_kepegawaian', 'label' => 'Status Kepegawaian', 'type' => 'select', 'required' => true, 'options' => ['tetap' => 'Tetap', 'kontrak' => 'Kontrak', 'honorer' => 'Honorer', 'magang' => 'Magang']],
            ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'col' => 'col-md-12'],
        ];
    }
}

