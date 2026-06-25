<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $model = new DashboardModel();
        $userId = Auth::id();
        $isMahasiswa = Auth::hasRole('mahasiswa');

        if ($isMahasiswa) {
            $this->view('dashboard/views/index', [
                'title' => 'Dashboard',
                'isMahasiswa' => true,
                'isBiroKepegawaian' => false,
                'biroStats' => null,
                'counts' => [],
                'mahasiswaCounts' => $model->mahasiswaCounts($userId),
                'dashboardNotifications' => $model->mahasiswaNotifications($userId),
            ]);
            return;
        }

        $isBiroKepegawaian = $model->isBiroKepegawaianDashboardUser($userId);

        $this->view('dashboard/views/index', [
            'title' => 'Dashboard',
            'isMahasiswa' => false,
            'counts' => $model->counts(),
            'isBiroKepegawaian' => $isBiroKepegawaian,
            'biroStats' => $isBiroKepegawaian ? $model->biroKepegawaianStats() : null,
            'dashboardNotifications' => $model->notifications($userId),
        ]);
    }
}
