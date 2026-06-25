<?php
require __DIR__ . '/app/bootstrap.php';
$db = Database::connection();

try {
    $db->exec("
        ALTER TABLE `litabmas_proposal`
        ADD COLUMN `anggota_dosen` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
        ADD COLUMN `anggota_mhs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
        ADD COLUMN `sdgs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
        ADD COLUMN `rab` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
        ADD COLUMN `surat_pendukung` varchar(255) DEFAULT NULL
    ");

    echo "Schema litabmas_proposal updated successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
