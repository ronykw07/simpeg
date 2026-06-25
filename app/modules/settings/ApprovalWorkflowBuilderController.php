<?php

class ApprovalWorkflowBuilderController extends Controller
{
    private PDO $db;

    public function __construct()
    {
        Auth::requireLogin();
        Auth::requirePermission('settings.view');
        $this->db = Database::connection();
    }

    public function index(): void
    {
        $rules = $this->db->query("
            SELECT acr.*, js.nama_jabatan, uk.nama_unit
            FROM approval_cuti_rules acr
            LEFT JOIN jabatan_struktural js ON js.id = acr.jabatan_struktural_id
            LEFT JOIN unit_kerja uk ON uk.id = acr.unit_kerja_id
            ORDER BY acr.id DESC
        ")->fetchAll();

        $steps = $this->db->query("
            SELECT s.*, r.nama_rule, js.nama_jabatan AS approver_jabatan, ro.name AS approver_role, u.name AS approver_user
            FROM approval_cuti_rule_steps s
            JOIN approval_cuti_rules r ON r.id = s.rule_id
            LEFT JOIN jabatan_struktural js ON js.id = s.approver_jabatan_struktural_id
            LEFT JOIN roles ro ON ro.id = s.approver_role_id
            LEFT JOIN users u ON u.id = s.approver_user_id
            ORDER BY s.rule_id, s.urutan
        ")->fetchAll();

        $jabatan = $this->db->query("SELECT id, nama_jabatan FROM jabatan_struktural ORDER BY nama_jabatan")->fetchAll();
        $roles = $this->db->query("SELECT id, name FROM roles ORDER BY name")->fetchAll();
        $users = $this->db->query("SELECT id, name, email FROM users WHERE status = 'active' ORDER BY name")->fetchAll();
        $units = $this->db->query("SELECT id, nama_unit FROM unit_kerja ORDER BY nama_unit")->fetchAll();

        $this->view('settings/views/approval_workflow_builder', [
            'title' => 'Workflow Builder Approval Cuti',
            'rules' => $rules,
            'steps' => $steps,
            'jabatan' => $jabatan,
            'roles' => $roles,
            'users' => $users,
            'units' => $units,
        ]);
    }

    public function storeRule(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $stmt = $this->db->prepare("
            INSERT INTO approval_cuti_rules
            (nama_rule, tipe_pegawai, jabatan_struktural_id, unit_kerja_id, aktif)
            VALUES
            (:nama_rule, :tipe_pegawai, :jabatan_struktural_id, :unit_kerja_id, :aktif)
        ");

        $stmt->execute([
            'nama_rule' => $_POST['nama_rule'],
            'tipe_pegawai' => $_POST['tipe_pegawai'],
            'jabatan_struktural_id' => $_POST['jabatan_struktural_id'] ?: null,
            'unit_kerja_id' => $_POST['unit_kerja_id'] ?: null,
            'aktif' => $_POST['aktif'] ?? 'ya',
        ]);

        flash('success', 'Rule approval cuti berhasil ditambahkan.');
        $this->redirect('/approval-workflow-builder');
    }

    public function storeStep(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $approverType = $_POST['approver_type'];
        $jabatanId = $approverType === 'jabatan_struktural' ? ($_POST['approver_jabatan_struktural_id'] ?: null) : null;
        $roleId = $approverType === 'role' ? ($_POST['approver_role_id'] ?: null) : null;
        $userId = $approverType === 'user' ? ($_POST['approver_user_id'] ?: null) : null;

        $stmt = $this->db->prepare("
            INSERT INTO approval_cuti_rule_steps
            (rule_id, urutan, approver_type, approver_jabatan_struktural_id, approver_role_id, approver_user_id, label)
            VALUES
            (:rule_id, :urutan, :approver_type, :jabatan_id, :role_id, :user_id, :label)
        ");

        $stmt->execute([
            'rule_id' => (int)$_POST['rule_id'],
            'urutan' => (int)$_POST['urutan'],
            'approver_type' => $approverType,
            'jabatan_id' => $jabatanId,
            'role_id' => $roleId,
            'user_id' => $userId,
            'label' => $_POST['label'] ?: null,
        ]);

        flash('success', 'Step approval berhasil ditambahkan.');
        $this->redirect('/approval-workflow-builder');
    }

    public function deleteStep(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $stmt = $this->db->prepare("DELETE FROM approval_cuti_rule_steps WHERE id = :id");
        $stmt->execute(['id' => (int)$_POST['id']]);

        flash('success', 'Step approval berhasil dihapus.');
        $this->redirect('/approval-workflow-builder');
    }
}
