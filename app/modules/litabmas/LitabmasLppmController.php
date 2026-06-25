<?php

class LitabmasLppmController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.lppm');

        $model = new LitabmasModel();
        $proposals = $model->all();
        
        $stats = [
            'total' => count($proposals),
            'pending' => count(array_filter($proposals, fn($p) => $p['status'] === 'diajukan')),
            'approved' => count(array_filter($proposals, fn($p) => in_array($p['status'], ['disetujui_lppm', 'direview', 'selesai']))),
            'rejected' => count(array_filter($proposals, fn($p) => $p['status'] === 'ditolak_lppm')),
        ];

        $periodeList = $model->db->query("SELECT * FROM litabmas_periode ORDER BY id DESC")->fetchAll();
        $reviewers = $model->db->query("
            SELECT u.id, u.name 
            FROM users u
            JOIN user_additional_roles uar ON uar.user_id = u.id
            JOIN roles r ON r.id = uar.role_id
            WHERE r.slug = 'reviewer-litabmas' AND uar.status = 'active'
        ")->fetchAll();

        $this->view('litabmas/views/lppm/index', [
            'title' => 'Dashboard LPPM Litabmas',
            'proposals' => $proposals,
            'stats' => $stats,
            'periodeList' => $periodeList,
            'reviewers' => $reviewers
        ]);
    }

    public function approve(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.approve');
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] === 'disetujui_lppm' ? 'disetujui_lppm' : 'ditolak_lppm';
        
        $model = new LitabmasModel();
        $model->update($id, ['status' => $status]);
        
        flash('success', 'Status proposal berhasil diperbarui menjadi ' . str_replace('_lppm', '', $status) . '.');
        $this->redirect('/litabmas/lppm');
    }

    public function assignReviewer(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.lppm');
        verify_csrf();

        $proposalId = (int)$_POST['proposal_id'];
        $reviewerId = (int)$_POST['reviewer_id'];
        
        $model = new LitabmasModel();
        
        $model->db->prepare("INSERT INTO litabmas_reviewer (proposal_id, reviewer_id) VALUES (?, ?)")
                 ->execute([$proposalId, $reviewerId]);
        
        $model->update($proposalId, ['status' => 'direview']);
        
        flash('success', 'Reviewer berhasil ditugaskan.');
        $this->redirect('/litabmas/lppm');
    }

    public function settings(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.settings');
        verify_csrf();

        $tahun = (int)$_POST['tahun'];
        $mulai = $_POST['tanggal_mulai'];
        $selesai = $_POST['tanggal_selesai'];
        $status = $_POST['status'];

        $model = new LitabmasModel();
        
        // If this one is set to active, deactivate others
        if ($status === 'aktif') {
            $model->db->query("UPDATE litabmas_periode SET status = 'nonaktif'");
        }

        $model->db->prepare("INSERT INTO litabmas_periode (tahun, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?)")
                 ->execute([$tahun, $mulai, $selesai, $status]);

        flash('success', 'Periode Litabmas berhasil ditambahkan.');
        $this->redirect('/litabmas/lppm/pengaturan');
    }

    public function pengaturan(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.settings');

        $model = new LitabmasModel();
        $periodeList = $model->db->query("SELECT * FROM litabmas_periode ORDER BY id DESC")->fetchAll();

        $this->view('litabmas/views/lppm/pengaturan', [
            'title' => 'Pengaturan Periode Litabmas',
            'periodeList' => $periodeList,
        ]);
    }
}
