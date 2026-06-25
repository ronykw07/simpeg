<?php

class Permission
{
    public static function loadForUser(int $userId): array
    {
        $db = Database::connection();

        $sql = "
            SELECT DISTINCT p.module, p.action
            FROM users u
            JOIN roles r ON r.id = u.role_id
            LEFT JOIN role_permissions rp ON rp.role_id = r.id
            LEFT JOIN permissions p ON p.id = rp.permission_id
            WHERE u.id = :user_id AND p.id IS NOT NULL

            UNION

            SELECT DISTINCT p.module, p.action
            FROM users u
            JOIN pegawai pg ON pg.user_id = u.id
            JOIN jabatan_struktural_permissions jsp ON jsp.jabatan_struktural_id = pg.jabatan_struktural_id
            JOIN permissions p ON p.id = jsp.permission_id
            WHERE u.id = :user_id

            UNION

            SELECT DISTINCT p.module, p.action
            FROM users u
            JOIN pegawai pg ON pg.user_id = u.id
            JOIN riwayat_jabatan_struktural rjs ON rjs.pegawai_id = pg.id AND rjs.status = 'active'
            JOIN jabatan_struktural_permissions jsp ON jsp.jabatan_struktural_id = rjs.jabatan_struktural_id
            JOIN permissions p ON p.id = jsp.permission_id
            WHERE u.id = :user_id

            UNION

            SELECT DISTINCT p.module, p.action
            FROM user_additional_roles uar
            JOIN role_permissions rp ON rp.role_id = uar.role_id
            JOIN permissions p ON p.id = rp.permission_id
            WHERE uar.user_id = :user_id AND uar.status = 'active'
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return array_map(
            fn ($row) => $row['module'] . '.' . $row['action'],
            $stmt->fetchAll()
        );
    }
}
