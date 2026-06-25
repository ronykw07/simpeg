<?php

class SettingModel extends CrudModel
{
    protected string $table = 'settings';
    protected array $fillable = ['setting_key', 'setting_value'];
    protected array $nullable = ['setting_value'];

    public function all(): array
    {
        return $this->db->query("SELECT id, setting_key, setting_value FROM settings ORDER BY setting_key")->fetchAll();
    }
}
