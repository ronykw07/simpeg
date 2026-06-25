<?php

function upload_file(array $file, string $folder, array $allowedExtensions, int $maxSizeMb = 5): ?string
{
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExtensions, true)) {
        throw new Exception('Format file tidak diizinkan.');
    }

    if ($file['size'] > ($maxSizeMb * 1024 * 1024)) {
        throw new Exception('Ukuran file terlalu besar.');
    }

    $filename = date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $targetDir = PUBLIC_PATH . '/uploads/' . trim($folder, '/');

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename);

    return trim($folder, '/') . '/' . $filename;
}

function generate_code(string $prefix): string
{
    return $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
}
