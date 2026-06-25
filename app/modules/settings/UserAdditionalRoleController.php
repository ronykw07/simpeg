<?php

class UserAdditionalRoleController extends Controller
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
        $users = $this->db->query("SELECT id, name, email FROM users WHERE status = 'active' ORDER BY name")->fetchAll();
        $roles = $this->db->query("SELECT id, name, slug FROM roles ORDER BY name")->fetchAll();

        $assignments = $this->db->query("
            SELECT uar.*, u.name AS user_name, r.name AS role_name, r.slug AS role_slug
            FROM user_additional_roles uar
            JOIN users u ON u.id = uar.user_id
            JOIN roles r ON r.id = uar.role_id
            ORDER BY uar.id DESC
        ")->fetchAll();

        $this->view('settings/views/user_additional_roles', [
            'title' => 'Role Tambahan User',
            'users' => $users,
            'roles' => $roles,
            'assignments' => $assignments,
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $stmt = $this->db->prepare("
            INSERT INTO user_additional_roles
            (user_id, role_id, assigned_by, start_date, end_date, status)
            VALUES
            (:user_id, :role_id, :assigned_by, :start_date, :end_date, 'active')
        ");

        $stmt->execute([
            'user_id' => (int)$_POST['user_id'],
            'role_id' => (int)$_POST['role_id'],
            'assigned_by' => Auth::id(),
            'start_date' => $_POST['start_date'] ?: null,
            'end_date' => $_POST['end_date'] ?: null,
        ]);

        flash('success', 'Role tambahan berhasil diberikan.');
        $this->redirect('/user-additional-roles');
    }

    public function delete(): void
    {
        verify_csrf();
        Auth::requirePermission('settings.update');

        $stmt = $this->db->prepare("UPDATE user_additional_roles SET status = 'inactive' WHERE id = :id");
        $stmt->execute(['id' => (int)$_POST['id']]);

        flash('success', 'Role tambahan berhasil dinonaktifkan.');
        $this->redirect('/user-additional-roles');
    }
}
