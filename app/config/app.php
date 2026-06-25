<?php

define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

define('APP_NAME', 'Sistem Terpadu Kampus');

$baseUrl = 'http://localhost/simpeg/public';
if (!empty($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $scriptDir = $scriptDir === '/' ? '' : $scriptDir;
    $baseUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $scriptDir;
}

define('BASE_URL', rtrim($baseUrl, '/'));
define('APP_DEBUG', true);
