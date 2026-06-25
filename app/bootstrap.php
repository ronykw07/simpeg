<?php

require __DIR__ . '/config/app.php';
require APP_PATH . '/config/constants.php';

$sessionPath = STORAGE_PATH . '/sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0775, true);
}

if (session_status() === PHP_SESSION_NONE) {
    session_save_path($sessionPath);
    session_start();
}

spl_autoload_register(function ($class) {
    $paths = [
        APP_PATH . '/core/' . $class . '.php',
        APP_PATH . '/modules/auth/' . $class . '.php',
        APP_PATH . '/modules/dashboard/' . $class . '.php',
        APP_PATH . '/modules/users/' . $class . '.php',
        APP_PATH . '/modules/kepegawaian/' . $class . '.php',
        APP_PATH . '/modules/sarpras/' . $class . '.php',
        APP_PATH . '/modules/proposal/' . $class . '.php',
        APP_PATH . '/modules/reports/' . $class . '.php',
        APP_PATH . '/modules/settings/' . $class . '.php',
        APP_PATH . '/modules/litabmas/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
            return;
        }
    }
});

foreach (glob(APP_PATH . '/helpers/*.php') as $helper) {
    require $helper;
}
