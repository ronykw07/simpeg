<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$router = new Router();

require BASE_PATH . '/routes.php';

$router->dispatch();
