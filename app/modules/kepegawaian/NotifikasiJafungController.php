<?php

class NotifikasiJafungController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.view');

        $db = Database::connection();
        $settings = $db->query("
            SELECT s.*, jf.nama_jabatan
            FROM setting_notifikasi_jafung s
            JOIN jabatan_fungsional jf ON jf.id = s.jabatan_fungsional_id
            ORDER BY jf.urutan
        ")->fetchAll();

        $this->view('kepegawaian/views/settings/notifikasi_jafung', [
            'title' => 'Setting Notifikasi Jafung',
            'settings' => $settings,
        ]);
    }
}
