<?php

class RoleModel extends CrudModel
{
    protected string $table = 'roles';
    protected array $fillable = ['name', 'slug', 'description'];
    protected array $nullable = ['description'];

    public function all(): array
    {
        $stmt = $this->db->query("SELECT id, name, slug, description FROM roles ORDER BY id");
        return $stmt->fetchAll();
    }
}
