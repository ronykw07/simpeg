<?php

abstract class CrudModel
{
    public PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $nullable = [];
    protected bool $hasUpdatedAt = false;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(array $data): int
    {
        $payload = $this->payload($data);
        $columns = array_keys($payload);
        $placeholders = array_map(static fn ($column) => ':' . $column, $columns);

        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")"
        );
        $stmt->execute($payload);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $payload = $this->payload($data, true);
        if (empty($payload)) {
            return;
        }

        $sets = array_map(static fn ($column) => "{$column} = :{$column}", array_keys($payload));
        $payload['id'] = $id;

        if ($this->hasUpdatedAt) {
            $sets[] = 'updated_at = NOW()';
        }

        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE {$this->primaryKey} = :id"
        );
        $stmt->execute($payload);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id");
        $stmt->execute(['id' => $id]);
    }

    protected function payload(array $data, bool $isUpdate = false): array
    {
        $payload = [];

        foreach ($this->fillable as $field) {
            if ($isUpdate && !array_key_exists($field, $data)) {
                continue;
            }

            $value = $data[$field] ?? null;

            if (is_string($value)) {
                $value = trim($value);
            }

            if ($value === '' && in_array($field, $this->nullable, true)) {
                $value = null;
            }

            $payload[$field] = $value;
        }

        return $payload;
    }
}
