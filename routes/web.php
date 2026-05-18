<?php
declare(strict_types=1);

/** @var Router $router */

// Público
$router->get('/', fn() => redirect(app_url('login')));
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/forgot-password', [AuthController::class, 'forgotForm']);
$router->post('/forgot-password', [AuthController::class, 'forgot']);
$router->get('/reset-password', [AuthController::class, 'resetForm']);
$router->post('/reset-password', [AuthController::class, 'reset']);

// Autenticado
$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

$router->get('/clientes', [ClienteController::class, 'index'], [AuthMiddleware::class]);
$router->post('/clientes', [ClienteController::class, 'store'], [AuthMiddleware::class]);
$router->post('/clientes/update', [ClienteController::class, 'update'], [AuthMiddleware::class]);
$router->post('/clientes/delete', [ClienteController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/pagos', [PagoController::class, 'index'], [AuthMiddleware::class]);
$router->post('/pagos', [PagoController::class, 'store'], [AuthMiddleware::class]);
$router->get('/mensualidades', [PagoController::class, 'mensualidades'], [AuthMiddleware::class]);
$router->post('/mensualidades/renovar', [PagoController::class, 'renovar'], [AuthMiddleware::class]);

// Solo administrador
$router->get('/usuarios', [UsuarioController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/usuarios', [UsuarioController::class, 'store'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/usuarios/update', [UsuarioController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);

$router->get('/bitacora', [BitacoraController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/bitacora/export', [BitacoraController::class, 'export'], [AuthMiddleware::class, AdminMiddleware::class]);

$router->get('/configuracion', [ConfigController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/configuracion', [ConfigController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);

$router->get('/reportes/pagos', [ReporteController::class, 'exportPagos'], [AuthMiddleware::class, AdminMiddleware::class]);
