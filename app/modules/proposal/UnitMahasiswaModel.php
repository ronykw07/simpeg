<?php

class UnitMahasiswaModel extends CrudModel
{
    protected string $table = 'unit_mahasiswa';
    protected bool $hasUpdatedAt = true;
    protected array $fillable = ['user_id', 'nama_unit', 'jenis_unit', 'pembina', 'ketua', 'email', 'no_hp', 'status'];
    protected array $nullable = ['pembina', 'ketua', 'email', 'no_hp'];

    public function create(array $data): int
    {
        $this->validateMahasiswaUser((int)($data['user_id'] ?? 0));
        $this->ensureUserIsAvailable((int)$data['user_id']);

        return parent::create($data);
    }

    public function update(int $id, array $data): void
    {
        $userId = (int)($data['user_id'] ?? 0);
        $this->validateMahasiswaUser($userId);
        $this->ensureUserIsAvailable($userId, $id);

        parent::update($id, $data);
    }

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT um.*, u.name AS akun_user, u.email AS akun_email
            FROM unit_mahasiswa um
            LEFT JOIN users u ON u.id = um.user_id
            ORDER BY um.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM unit_mahasiswa
            WHERE user_id = :user_id AND status = 'active'
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    private function validateMahasiswaUser(int $userId): void
    {
        if ($userId <= 0) {
            throw new RuntimeException('Akun mahasiswa wajib dipilih.');
        }

        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.id = :user_id
              AND r.slug = 'mahasiswa'
              AND u.status = 'active'
        ");
        $stmt->execute(['user_id' => $userId]);

        if ((int)($stmt->fetch()['total'] ?? 0) <= 0) {
            throw new RuntimeException('Akun yang dipilih harus role mahasiswa dan berstatus aktif.');
        }
    }

    private function ensureUserIsAvailable(int $userId, ?int $ignoreId = null): void
    {
        $sql = "SELECT id, nama_unit FROM unit_mahasiswa WHERE user_id = :user_id";
        $params = ['user_id' => $userId];

        if ($ignoreId !== null) {
            $sql .= " AND id <> :id";
            $params['id'] = $ignoreId;
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        if ($row) {
            throw new RuntimeException('Akun mahasiswa ini sudah terhubung dengan unit ' . $row['nama_unit'] . '. Satu akun hanya boleh memiliki satu Unit Mahasiswa.');
        }
    }
}
