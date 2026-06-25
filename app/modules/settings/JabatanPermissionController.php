<?php

class JabatanPermissionController extends Controller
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
        $jabatan = $this->db->query("SELECT * FROM jabatan_struktural ORDER BY nama_jabatan")->fetchAll();
        $permissions = $this->db->query("SELECT * FROM permissions ORDER BY module, action")->fetchAll();
        $rows = $this->db->query("SELECT jabatan_struktural_id, permission_id FROM jabatan_struktural_permissions")->fetchAll();

        $selected = [];
        foreach ($rows as $row) {
            $selected[$row['jabatan_struktural_id']][] = $row['permission_id'];
        }

        $this->view('settings/views/jabatan_permissions', [
            'title' => 'Permission Jabatan Struktural',
            'jabatan' => $jabatan,
            'permissions' => $permissions,
            'selected' => $selected,
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $jabatanId = (int)($_POST['jabatan_struktural_id'] ?? 0);
        $permissionIds = $_POST['permission_ids'] ?? [];

        if ($jabatanId <= 0) {
            flash('error', 'Jabatan struktural tidak valid.');
            $this->redirect('/jabatan-permissions');
        }

        $this->db->beginTransaction();

        $delete = $this->db->prepare("DELETE FROM jabatan_struktural_permissions WHERE jabatan_struktural_id = :id");
        $delete->execute(['id' => $jabatanId]);

        $insert = $this->db->prepare("
            INSERT INTO jabatan_struktural_permissions (jabatan_struktural_id, permission_id)
            VALUES (:jabatan_struktural_id, :permission_id)
        ");

        foreach ($permissionIds as $permissionId) {
            $insert->execute([
                'jabatan_struktural_id' => $jabatanId,
                'permission_id' => (int)$permissionId,
            ]);
        }

        $this->db->commit();

        flash('success', 'Permission jabatan struktural berhasil diperbarui.');
        $this->redirect('/jabatan-permissions');
    }
}
