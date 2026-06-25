<?php

class PermissionModel extends CrudModel
{
    protected string $table = 'permissions';
    protected array $fillable = ['module', 'action', 'label', 'description'];
    protected array $nullable = ['description'];

    public function all(): array
    {
        return $this->db->query("SELECT id, module, action, label, description FROM permissions ORDER BY module, action")->fetchAll();
    }
}
