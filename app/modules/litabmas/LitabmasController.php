<?php

class LitabmasController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.view');

        $model = new LitabmasModel();
        $proposals = $model->getProposalsByUser(Auth::id());
        $periode = $model->getActivePeriode();
        $maxBudget = $model->getMaxBudget(Auth::id());

        $this->view('litabmas/views/pengusul/index', [
            'title' => 'Proposal Litabmas Saya',
            'proposals' => $proposals,
            'periode' => $periode,
            'maxBudget' => $maxBudget,
            'canCreate' => Auth::can('litabmas.create') && $periode !== null,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.create');

        $model = new LitabmasModel();
        $periode = $model->getActivePeriode();
        if (!$periode) {
            flash('error', 'Tidak ada periode penerimaan proposal yang aktif.');
            $this->redirect('/litabmas');
        }

        // Get Dosen list for dropdown
        $dosenList = $model->db->query("SELECT user_id, nama, nidn FROM pegawai WHERE tipe_pegawai = 'dosen'")->fetchAll();

        $this->view('litabmas/views/pengusul/form', [
            'title' => 'Input Proposal Litabmas',
            'periode' => $periode,
            'maxBudget' => $model->getMaxBudget(Auth::id()),
            'dosenList' => $dosenList
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.create');
        verify_csrf();

        $model = new LitabmasModel();
        $periode = $model->getActivePeriode();
        if (!$periode) {
            flash('error', 'Tidak ada periode aktif.');
            $this->redirect('/litabmas');
        }

        $maxBudget = $model->getMaxBudget(Auth::id());
        
        // Process RAB
        $rabItems = $_POST['rab_item'] ?? [];
        $rabQtys = $_POST['rab_qty'] ?? [];
        $rabPrices = $_POST['rab_price'] ?? [];
        
        $rabArray = [];
        $danaUsulan = 0;
        
        for ($i = 0; $i < count($rabItems); $i++) {
            if (!empty($rabItems[$i])) {
                $q = (float)$rabQtys[$i];
                $p = (float)$rabPrices[$i];
                $t = $q * $p;
                $rabArray[] = [
                    'item' => $rabItems[$i],
                    'qty' => $q,
                    'price' => $p,
                    'total' => $t
                ];
                $danaUsulan += $t;
            }
        }
        
        if ($danaUsulan > $maxBudget) {
            flash('error', 'Total RAB (Rp ' . number_format($danaUsulan, 0, ',', '.') . ') melebihi batas maksimal anggaran Anda (Rp ' . number_format($maxBudget, 0, ',', '.') . ').');
            $this->redirect('/litabmas/create');
        }

        // Uploads
        $uploadDir = PUBLIC_PATH . '/uploads/litabmas/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $fileProposal = '';
        if (isset($_FILES['file_proposal']) && $_FILES['file_proposal']['error'] === UPLOAD_ERR_OK) {
            $filename = uniqid('prop_') . '_' . basename($_FILES['file_proposal']['name']);
            move_uploaded_file($_FILES['file_proposal']['tmp_name'], $uploadDir . $filename);
            $fileProposal = 'uploads/litabmas/' . $filename;
        }

        $suratPendukung = '';
        if (isset($_FILES['surat_pendukung']) && $_FILES['surat_pendukung']['error'] === UPLOAD_ERR_OK) {
            $filename2 = uniqid('surat_') . '_' . basename($_FILES['surat_pendukung']['name']);
            move_uploaded_file($_FILES['surat_pendukung']['tmp_name'], $uploadDir . $filename2);
            $suratPendukung = 'uploads/litabmas/' . $filename2;
        }

        $data = [
            'periode_id' => $periode['id'],
            'user_id' => Auth::id(),
            'judul' => $_POST['judul'],
            'abstrak' => $_POST['abstrak'],
            'jenis_kegiatan' => $_POST['jenis_kegiatan'],
            'dana_usulan' => $danaUsulan,
            'file_proposal' => $fileProposal,
            'surat_pendukung' => $suratPendukung,
            'anggota_dosen' => json_encode($_POST['anggota_dosen'] ?? []),
            'anggota_mhs' => json_encode($_POST['anggota_mhs'] ?? []),
            'sdgs' => json_encode($_POST['sdgs'] ?? []),
            'status' => 'draft'
        ];

        $model->create($data);
        flash('success', 'Proposal berhasil disimpan sebagai draft. Silakan ajukan jika sudah final.');
        $this->redirect('/litabmas');
    }

    public function submit(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.create');
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $model = new LitabmasModel();
        
        $proposal = $model->db->query("SELECT * FROM litabmas_proposal WHERE id = $id AND user_id = " . Auth::id())->fetch();
        if (!$proposal) {
            flash('error', 'Proposal tidak ditemukan.');
            $this->redirect('/litabmas');
        }

        $model->update($id, ['status' => 'diajukan']);
        flash('success', 'Proposal berhasil diajukan ke LPPM.');
        $this->redirect('/litabmas');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.create');
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $model = new LitabmasModel();
        
        $proposal = $model->db->query("SELECT * FROM litabmas_proposal WHERE id = $id AND user_id = " . Auth::id())->fetch();
        if ($proposal && $proposal['status'] === 'draft') {
            $model->delete($id);
            flash('success', 'Proposal berhasil dihapus.');
        } else {
            flash('error', 'Hanya proposal draft yang dapat dihapus.');
        }

        $this->redirect('/litabmas');
    }
}
