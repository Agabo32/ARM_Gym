<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$router = new Router();
require __DIR__ . '/routes/web.php';
require __DIR__ . '/routes/api.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$router->dispatch($method, $uri);
