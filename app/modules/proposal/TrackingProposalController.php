<?php

class TrackingProposalController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('proposal.view');

        $proposalModel = new ProposalModel();
        $canApprove = $proposalModel->isKabiroKemahasiswaanUser((int)Auth::id());
        $canManage = Auth::can('proposal.verify') || $canApprove;
        $items = (new TrackingProposalModel())->all((int)Auth::id(), $canManage);

        $this->view('proposal/views/tracking_proposal/index', [
            'title' => 'Tracking Proposal',
            'subtitle' => $canManage ? 'Pantau dan tambahkan riwayat status proposal.' : 'Pantau riwayat status proposal unit mahasiswa Anda.',
            'items' => $items,
            'timelineTitle' => 'Timeline Tracking Proposal',
            'timelineSubtitle' => 'Alur perubahan status terbaru dari proposal mahasiswa.',
            'timelineItems' => $items,
            'columns' => [
                ['key' => 'id', 'label' => 'ID'],
                ['key' => 'kode_proposal', 'label' => 'Kode'],
                ['key' => 'judul', 'label' => 'Judul'],
                ['key' => 'nama_unit', 'label' => 'Unit'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'catatan', 'label' => 'Catatan'],
                ['key' => 'updated_by_name', 'label' => 'Diupdate Oleh'],
                ['key' => 'created_at', 'label' => 'Waktu'],
            ],
            'fields' => [
                ['name' => 'proposal_id', 'label' => 'Proposal', 'type' => 'select', 'required' => true, 'options' => $proposalModel->proposalOptions((int)Auth::id(), $canManage)],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['verifikasi_admin' => 'Verifikasi Kabiro', 'revisi' => 'Revisi', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Selesai']],
                ['name' => 'catatan', 'label' => 'Catatan', 'type' => 'textarea', 'col' => 'col-md-12'],
            ],
            'createUrl' => url('/tracking-proposal/store'),
            'updateUrl' => '#',
            'deleteUrl' => '#',
            'canCreate' => $canApprove,
            'canUpdate' => false,
            'canDelete' => false,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $model = new ProposalModel();
        if (!$model->isKabiroKemahasiswaanUser((int)Auth::id())) {
            flash('error', 'Tracking approval proposal hanya dapat ditambahkan Kabiro Kemahasiswaan.');
            $this->redirect('/tracking-proposal');
        }

        $this->runCrudAction(function () use ($model) {
            $data = $_POST;
            if (!empty($data['proposal_id']) && !empty($data['status'])) {
                $model->updateStatus((int)$data['proposal_id'], $data['status'], $data['catatan'] ?? null, (int)Auth::id());
            }
        }, '/tracking-proposal', 'Tracking proposal berhasil ditambahkan.');
    }
}
