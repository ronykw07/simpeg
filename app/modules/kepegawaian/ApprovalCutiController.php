<?php

class ApprovalCutiController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.view');

        $db = Database::connection();
        $rules = $db->query("SELECT id, nama_rule, tipe_pegawai, aktif FROM approval_cuti_rules ORDER BY id DESC")->fetchAll();

        $this->view('kepegawaian/views/settings/approval_cuti', [
            'title' => 'Setting Approval Cuti',
            'rules' => $rules,
        ]);
    }
}
