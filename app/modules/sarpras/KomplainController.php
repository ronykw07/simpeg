<?php

class KomplainController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $model = new KomplainModel();
        $userId = $model->resolveValidUserId(Auth::id());
        $canApprove = $model->isKepalaBiroSarprasUser($userId) && Auth::can('sarpras.update');
        $canCreate = $model->isPegawaiUser($userId) && Auth::can('sarpras.create');

        if (!$canCreate && !$canApprove && !Auth::can('sarpras.view')) {
            http_response_code(403);
            require APP_PATH . '/views/errors/403.php';
            return;
        }

        $this->view('sarpras/views/komplain/index', [
            'title' => 'Komplain Sarpras',
            'items' => $items = $model->forUser($userId, $canApprove || Auth::can('sarpras.view')),
            'trackingMap' => $model->trackingMapForItems($items),
            'kategoriOptions' => $model->kategoriOptions(),
            'canCreate' => $canCreate,
            'canApprove' => $canApprove,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        verify_csrf();

        $model = new KomplainModel();
        $userId = $model->resolveValidUserId(Auth::id());
        if ($userId <= 0 || !$model->isPegawaiUser($userId) || !Auth::can('sarpras.create')) {
            flash('error', 'Hanya akun pegawai dosen/tendik yang memiliki permission Buat Komplain yang dapat membuat komplain.');
            $this->redirect('/komplain');
        }

        try {
            $model->createForPelapor((int)$userId, $_POST);
            flash('success', 'Komplain berhasil diajukan.');
        } catch (Throwable $exception) {
            flash('error', APP_DEBUG ? $exception->getMessage() : 'Komplain gagal diajukan.');
        }

        $this->redirect('/komplain');
    }

    public function update(): void
    {
        Auth::requireLogin();
        verify_csrf();

        $model = new KomplainModel();
        if (!$model->isKepalaBiroSarprasUser(Auth::id()) || !Auth::can('sarpras.update')) {
            flash('error', 'Jawaban komplain hanya dapat dilakukan Kepala Biro Sarpras.');
            $this->redirect('/komplain');
        }

        try {
            $model->updateSolusi((int)($_POST['id'] ?? 0), $_POST, $model->resolveValidUserId(Auth::id()));
            flash('success', 'Jawaban/solusi komplain berhasil disimpan.');
        } catch (Throwable $exception) {
            flash('error', APP_DEBUG ? $exception->getMessage() : 'Jawaban komplain gagal diproses.');
        }

        $this->redirect('/komplain');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        verify_csrf();

        $model = new KomplainModel();
        if (!$model->isKepalaBiroSarprasUser(Auth::id()) || !Auth::can('sarpras.update')) {
            flash('error', 'Hapus komplain hanya dapat dilakukan Kepala Biro Sarpras.');
            $this->redirect('/komplain');
        }

        try {
            $model->deleteWithTracking((int)($_POST['id'] ?? 0));
            flash('success', 'Komplain berhasil dihapus.');
        } catch (Throwable $exception) {
            flash('error', APP_DEBUG ? $exception->getMessage() : 'Komplain gagal dihapus.');
        }

        $this->redirect('/komplain');
    }
}
