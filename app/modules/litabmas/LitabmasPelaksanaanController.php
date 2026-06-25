<?php

class LitabmasPelaksanaanController extends Controller
{
    private function checkAccess($id): array
    {
        Auth::requireLogin();
        $model = new LitabmasModel();
        $proposal = $model->db->query("SELECT * FROM litabmas_proposal WHERE id = $id AND user_id = " . Auth::id())->fetch();
        
        if (!$proposal) {
            flash('error', 'Proposal tidak ditemukan atau Anda tidak memiliki akses.');
            $this->redirect('/litabmas');
            exit;
        }

        if (!in_array($proposal['status'], ['disetujui_lppm', 'direview', 'selesai', 'revisi'])) {
            flash('error', 'Pelaksanaan hanya tersedia untuk proposal yang sudah disetujui.');
            $this->redirect('/litabmas');
            exit;
        }
        
        return [$model, $proposal];
    }

    public function catatan(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        [$model, $proposal] = $this->checkAccess($id);
        $catatan = $model->db->query("SELECT * FROM litabmas_catatan WHERE proposal_id = $id ORDER BY tanggal DESC, id DESC")->fetchAll();

        $this->view('litabmas/views/pelaksanaan/catatan', [
            'title' => 'Catatan Harian: ' . $proposal['judul'],
            'proposal' => $proposal,
            'catatan' => $catatan
        ]);
    }

    public function storeCatatan(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        [$model, $proposal] = $this->checkAccess($id);
        verify_csrf();

        $uploadDir = PUBLIC_PATH . '/uploads/litabmas_pelaksanaan/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);

        $fileLampiran = '';
        if (isset($_FILES['file_lampiran']) && $_FILES['file_lampiran']['error'] === UPLOAD_ERR_OK) {
            $filename = uniqid('log_') . '_' . basename($_FILES['file_lampiran']['name']);
            move_uploaded_file($_FILES['file_lampiran']['tmp_name'], $uploadDir . $filename);
            $fileLampiran = 'uploads/litabmas_pelaksanaan/' . $filename;
        }

        $stmt = $model->db->prepare("INSERT INTO litabmas_catatan (proposal_id, tanggal, kegiatan, persentase, file_lampiran) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $id, 
            $_POST['tanggal'], 
            $_POST['kegiatan'], 
            $_POST['persentase'], 
            $fileLampiran
        ]);

        flash('success', 'Catatan harian berhasil ditambahkan.');
        $this->redirect("/litabmas/pelaksanaan/catatan?id=$id");
    }

    public function laporan(int $id, string $jenis): void
    {
        [$model, $proposal] = $this->checkAccess($id);
        $jenisLabel = $jenis === 'kemajuan' ? 'Kemajuan' : 'Akhir';
        
        $stmt = $model->db->prepare("SELECT * FROM litabmas_laporan WHERE proposal_id = ? AND jenis = ?");
        $stmt->execute([$id, $jenis]);
        $laporan = $stmt->fetch();

        $this->view('litabmas/views/pelaksanaan/laporan', [
            'title' => 'Laporan ' . $jenisLabel . ': ' . $proposal['judul'],
            'proposal' => $proposal,
            'laporan' => $laporan,
            'jenis' => $jenis,
            'jenisLabel' => $jenisLabel
        ]);
    }

    public function kemajuan(): void
    {
        $this->laporan((int)($_GET['id'] ?? 0), 'kemajuan');
    }

    public function akhir(): void
    {
        $this->laporan((int)($_GET['id'] ?? 0), 'akhir');
    }

    public function storeLaporan(int $id, string $jenis): void
    {
        [$model, $proposal] = $this->checkAccess($id);
        verify_csrf();

        $uploadDir = PUBLIC_PATH . '/uploads/litabmas_pelaksanaan/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);

        $fileLaporan = '';
        if (isset($_FILES['file_laporan']) && $_FILES['file_laporan']['error'] === UPLOAD_ERR_OK) {
            $filename = uniqid('lap_') . '_' . basename($_FILES['file_laporan']['name']);
            move_uploaded_file($_FILES['file_laporan']['tmp_name'], $uploadDir . $filename);
            $fileLaporan = 'uploads/litabmas_pelaksanaan/' . $filename;
        }

        if (!$fileLaporan && empty($_POST['existing_laporan'])) {
            flash('error', 'File laporan wajib diunggah.');
            $this->redirect("/litabmas/pelaksanaan/$jenis?id=$id");
            return;
        }

        // Check if exists
        $stmt = $model->db->prepare("SELECT id, file_laporan FROM litabmas_laporan WHERE proposal_id = ? AND jenis = ?");
        $stmt->execute([$id, $jenis]);
        $exist = $stmt->fetch();

        if (!$fileLaporan && $exist) {
            $fileLaporan = $exist['file_laporan'];
        }

        if ($exist) {
            $model->db->prepare("UPDATE litabmas_laporan SET ringkasan = ?, file_laporan = ?, created_at = NOW() WHERE id = ?")
                  ->execute([$_POST['ringkasan'], $fileLaporan, $exist['id']]);
        } else {
            $model->db->prepare("INSERT INTO litabmas_laporan (proposal_id, jenis, ringkasan, file_laporan) VALUES (?, ?, ?, ?)")
                  ->execute([$id, $jenis, $_POST['ringkasan'], $fileLaporan]);
        }

        flash('success', 'Laporan berhasil diunggah.');
        $this->redirect("/litabmas/pelaksanaan/$jenis?id=$id");
    }

    public function storeKemajuan(): void
    {
        $this->storeLaporan((int)($_POST['id'] ?? 0), 'kemajuan');
    }

    public function storeAkhir(): void
    {
        $this->storeLaporan((int)($_POST['id'] ?? 0), 'akhir');
    }
}
