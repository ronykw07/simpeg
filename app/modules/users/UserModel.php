<?php

class UserModel extends CrudModel
{
    protected string $table = 'users';
    protected bool $hasUpdatedAt = true;

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT u.id, u.name, u.email, u.role_id, r.name AS role, u.status
            FROM users u
            JOIN roles r ON r.id = u.role_id
            ORDER BY u.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password, role_id, status)
            VALUES (:name, :email, :password, :role_id, :status)
        ");
        $stmt->execute([
            'name' => trim($data['name'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'password' => password_hash($data['password'] ?? 'password', PASSWORD_DEFAULT),
            'role_id' => (int)($data['role_id'] ?? 0),
            'status' => $data['status'] ?? 'active',
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $payload = [
            'id' => $id,
            'name' => trim($data['name'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'role_id' => (int)($data['role_id'] ?? 0),
            'status' => $data['status'] ?? 'active',
        ];
        $passwordSql = '';

        if (!empty($data['password'])) {
            $payload['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $passwordSql = ', password = :password';
        }

        $stmt = $this->db->prepare("
            UPDATE users
            SET name = :name, email = :email, role_id = :role_id, status = :status{$passwordSql}, updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute($payload);
    }
}
