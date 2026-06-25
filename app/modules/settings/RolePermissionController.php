<?php

class RolePermissionController extends Controller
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
        $roles = $this->db->query("SELECT * FROM roles ORDER BY id")->fetchAll();
        $permissions = $this->db->query("SELECT * FROM permissions ORDER BY module, action")->fetchAll();
        $rows = $this->db->query("SELECT role_id, permission_id FROM role_permissions")->fetchAll();

        $selected = [];
        foreach ($rows as $row) {
            $selected[$row['role_id']][] = $row['permission_id'];
        }

        $this->view('settings/views/role_permissions', [
            'title' => 'Role Permission Builder',
            'roles' => $roles,
            'permissions' => $permissions,
            'selected' => $selected,
        ]);
    }

    public function update(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $roleId = (int)($_POST['role_id'] ?? 0);
        $permissionIds = $_POST['permission_ids'] ?? [];

        if ($roleId <= 0) {
            flash('error', 'Role tidak valid.');
            $this->redirect('/role-permissions');
        }

        $this->db->beginTransaction();

        $delete = $this->db->prepare("DELETE FROM role_permissions WHERE role_id = :role_id");
        $delete->execute(['role_id' => $roleId]);

        $insert = $this->db->prepare("
            INSERT INTO role_permissions (role_id, permission_id)
            VALUES (:role_id, :permission_id)
        ");

        foreach ($permissionIds as $permissionId) {
            $insert->execute([
                'role_id' => $roleId,
                'permission_id' => (int)$permissionId,
            ]);
        }

        $this->db->commit();

        flash('success', 'Permission role berhasil diperbarui.');
        $this->redirect('/role-permissions');
    }
}
