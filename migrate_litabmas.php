<?php
require __DIR__ . '/app/bootstrap.php';

$db = Database::connection();

try {

    // 1. Create Tables
    $db->exec("
        CREATE TABLE IF NOT EXISTS `litabmas_periode` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `tahun` int(4) NOT NULL,
          `tanggal_mulai` date NOT NULL,
          `tanggal_selesai` date NOT NULL,
          `status` enum('aktif','nonaktif') DEFAULT 'nonaktif',
          `created_at` datetime DEFAULT current_timestamp(),
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS `litabmas_proposal` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `periode_id` int(11) NOT NULL,
          `user_id` int(11) NOT NULL,
          `judul` varchar(255) NOT NULL,
          `abstrak` text DEFAULT NULL,
          `jenis_kegiatan` enum('penelitian','pengabdian') NOT NULL,
          `dana_usulan` decimal(15,2) NOT NULL,
          `file_proposal` varchar(255) DEFAULT NULL,
          `status` enum('draft','diajukan','disetujui_lppm','ditolak_lppm','direview','revisi','selesai') DEFAULT 'draft',
          `created_at` datetime DEFAULT current_timestamp(),
          `updated_at` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          FOREIGN KEY (`periode_id`) REFERENCES `litabmas_periode`(`id`),
          FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS `litabmas_reviewer` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `proposal_id` int(11) NOT NULL,
          `reviewer_id` int(11) NOT NULL,
          `nilai` decimal(5,2) DEFAULT NULL,
          `komentar` text DEFAULT NULL,
          `status_review` enum('pending','selesai') DEFAULT 'pending',
          `created_at` datetime DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          FOREIGN KEY (`proposal_id`) REFERENCES `litabmas_proposal`(`id`),
          FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 2. Insert Roles
    $roles = [
        ['name' => 'Ketua LPPM', 'slug' => 'ketua-lppm', 'description' => 'Ketua LPPM'],
        ['name' => 'Sekretaris LPPM', 'slug' => 'sekretaris-lppm', 'description' => 'Sekretaris LPPM'],
        ['name' => 'Reviewer Litabmas', 'slug' => 'reviewer-litabmas', 'description' => 'Reviewer Litabmas']
    ];

    $stmtRole = $db->prepare("INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)");
    $roleIds = [];
    foreach ($roles as $r) {
        $exist = $db->prepare("SELECT id FROM roles WHERE slug = ?");
        $exist->execute([$r['slug']]);
        if ($res = $exist->fetch()) {
            $roleIds[$r['slug']] = $res['id'];
        } else {
            $stmtRole->execute([$r['name'], $r['slug'], $r['description']]);
            $roleIds[$r['slug']] = $db->lastInsertId();
        }
    }

    // 3. Insert Permissions
    $permissions = [
        ['module' => 'litabmas', 'action' => 'view', 'description' => 'Melihat modul litabmas (pengusul)'],
        ['module' => 'litabmas', 'action' => 'create', 'description' => 'Membuat usulan litabmas'],
        ['module' => 'litabmas', 'action' => 'lppm', 'description' => 'Akses modul LPPM (approve & assign)'],
        ['module' => 'litabmas', 'action' => 'settings', 'description' => 'Mengatur periode litabmas'],
        ['module' => 'litabmas', 'action' => 'review', 'description' => 'Akses modul Reviewer litabmas']
    ];

    $stmtPerm = $db->prepare("INSERT INTO permissions (module, action, description) VALUES (?, ?, ?)");
    $permIds = [];
    foreach ($permissions as $p) {
        $exist = $db->prepare("SELECT id FROM permissions WHERE module = ? AND action = ?");
        $exist->execute([$p['module'], $p['action']]);
        if ($res = $exist->fetch()) {
            $permIds[$p['action']] = $res['id'];
        } else {
            $stmtPerm->execute([$p['module'], $p['action'], $p['description']]);
            $permIds[$p['action']] = $db->lastInsertId();
        }
    }

    // 4. Map Roles to Permissions
    $stmtMap = $db->prepare("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
    
    $lppmRoles = [$roleIds['ketua-lppm'], $roleIds['sekretaris-lppm']];
    foreach ($lppmRoles as $rid) {
        $stmtMap->execute([$rid, $permIds['lppm']]);
        $stmtMap->execute([$rid, $permIds['settings']]);
    }
    
    $stmtMap->execute([$roleIds['reviewer-litabmas'], $permIds['review']]);
    
    $existDosen = $db->query("SELECT id FROM roles WHERE slug = 'dosen'")->fetch();
    if ($existDosen) {
        $dosenRoleId = $existDosen['id'];
        $stmtMap->execute([$dosenRoleId, $permIds['view']]);
        $stmtMap->execute([$dosenRoleId, $permIds['create']]);
    }

    echo "Migration completed successfully!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
