<?php

class RiwayatCutiController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $model = new CutiModel();
        $userId = Auth::id();
        $isBiro = $model->isBiroKepegawaianUser($userId) || Auth::hasRole('super_admin') || Auth::hasRole(['admin_kepegawaian', 'kepala_kepegawaian']);
        $pegawaiProfile = $model->cutiPegawaiByUser($userId);

        if (Auth::hasRole('mahasiswa') || (!$isBiro && !$pegawaiProfile && !Auth::can('cuti.view'))) {
            http_response_code(403);
            require APP_PATH . '/views/errors/403.php';
            exit;
        }

        $month = $_GET['bulan'] ?? date('Y-m');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $rows = $isBiro
            ? $model->riwayatCutiDosen(null, $month)
            : $model->riwayatCutiDosenByUser($userId, $month);

        $this->view('kepegawaian/views/cuti/riwayat', [
            'title' => 'Riwayat Cuti Pegawai',
            'items' => $rows,
            'calendarItems' => $rows,
            'month' => $month,
            'isBiro' => $isBiro,
        ]);
    }
}
