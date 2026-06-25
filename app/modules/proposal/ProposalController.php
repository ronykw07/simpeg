<?php

class ProposalController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.view');

        $model = new ProposalModel();
        $canApprove = $model->isKabiroKemahasiswaanUser((int)Auth::id());
        $canManage = $canApprove || Auth::can('proposal.verify');
        $unit = $model->unitForUser((int)Auth::id());
        $items = $model->all((int)Auth::id(), $canManage);

        $this->view('proposal/views/proposal/index', [
            'title' => 'Proposal Mahasiswa',
            'subtitle' => $canManage
                ? 'Kelola seluruh proposal mahasiswa.'
                : ($unit ? 'Kelola proposal untuk unit ' . $unit['nama_unit'] . '.' : 'Akun ini belum dimapping ke Unit Mahasiswa. Hubungi Super Admin.'),
            'items' => $items,
            'trackingMap' => $model->trackingMapForItems($items),
            'unit' => $unit,
            'unitOptions' => $this->options("SELECT um.id, CONCAT(um.nama_unit, ' - ', u.name) AS label FROM unit_mahasiswa um JOIN users u ON u.id = um.user_id JOIN roles r ON r.id = u.role_id WHERE um.status = 'active' AND u.status = 'active' AND r.slug = 'mahasiswa' ORDER BY um.nama_unit"),
            'statusLabels' => ProposalModel::STATUS_LABELS,
            'canCreate' => Auth::can('proposal.create') && ($canManage || $unit !== null),
            'canUpdate' => Auth::can('proposal.update'),
            'canDelete' => $canManage,
            'canManage' => $canManage,
            'canApprove' => $canApprove,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.create');

        $this->runCrudAction(function () {
            $model = new ProposalModel();

            if (!$this->canManage($model)) {
                $model->createForStudent((int)Auth::id(), $_POST);
                return;
            }

            $data = $_POST;
            $unit = (new UnitMahasiswaModel())->find((int)($data['unit_mahasiswa_id'] ?? 0));
            if (!$unit || empty($unit['user_id'])) {
                throw new RuntimeException('Unit Mahasiswa belum memiliki akun mahasiswa aktif.');
            }
            $data['user_id'] = (int)$unit['user_id'];
            if (empty($data['status'])) {
                $data['status'] = 'diajukan';
            }
            $model->create($data);
        }, '/proposal', 'Proposal berhasil ditambahkan.');
    }

    public function update(): void
    {
        Auth::requireLogin();

        $this->runCrudAction(function () {
            $model = new ProposalModel();
            $id = (int)($_POST['id'] ?? 0);

            if (!$this->canManage($model)) {
                Auth::requirePermission('proposal.update');
                $model->updateForStudent($id, (int)Auth::id(), $_POST);
                return;
            }

            $model->update($id, $_POST);
        }, '/proposal', 'Proposal berhasil diperbarui.');
    }

    public function status(): void
    {
        Auth::requireLogin();

        $model = new ProposalModel();
        if (!$model->isKabiroKemahasiswaanUser((int)Auth::id())) {
            flash('error', 'Approval proposal hanya dapat dilakukan Kabiro Kemahasiswaan.');
            $this->redirect('/proposal');
        }

        $this->runCrudAction(function () use ($model) {
            $model->updateStatus(
                (int)($_POST['id'] ?? 0),
                (string)($_POST['status'] ?? ''),
                $_POST['catatan'] ?? null,
                (int)Auth::id()
            );
        }, '/proposal', 'Status proposal berhasil diperbarui.');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        $model = new ProposalModel();
        if (!$this->canManage($model)) {
            Auth::requirePermission('proposal.verify');
        }

        $this->runCrudAction(fn () => $model->delete((int)($_POST['id'] ?? 0)), '/proposal', 'Proposal berhasil dihapus.');
    }

    private function canManage(?ProposalModel $model = null): bool
    {
        $model ??= new ProposalModel();
        return Auth::can('proposal.verify') || $model->isKabiroKemahasiswaanUser((int)Auth::id());
    }
}
