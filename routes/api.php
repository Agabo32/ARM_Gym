<?php
declare(strict_types=1);

/** @var Router $router */

$router->get('/api/clientes', [ApiController::class, 'clientes']);
$router->get('/api/clientes/buscar', [ApiController::class, 'buscarClientes']);
$router->get('/api/clientes/cedula', [ApiController::class, 'buscarPorCedula']);
$router->get('/api/dashboard', [ApiController::class, 'dashboardStats']);
$router->get('/api/bitacora', [ApiController::class, 'bitacora']);

// Cliente por ID - manejado en index con regex alternativo via query
$router->get('/api/cliente', function () {
    $id = (int)($_GET['id'] ?? 0);
    (new ApiController())->cliente($id);
});
