<?php
$user = Auth::user();
$configModel = new ConfigModel();
$gymNombre = $configModel->get('gym_nombre', APP_NAME);
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$base = parse_url(APP_URL, PHP_URL_PATH) ?: '';
if ($base && str_starts_with($currentPath, $base)) {
    $currentPath = substr($currentPath, strlen($base)) ?: '/';
}
?>
<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? APP_NAME) ?> | <?= e($gymNombre) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: { 900: '#0a0a0b', 800: '#111113', 700: '#1a1a1e', 600: '#242428' },
                        accent: { DEFAULT: '#00d4aa', dark: '#00b894' }
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <meta name="base-url" content="<?= app_url() ?>">
</head>
<body class="bg-dark-900 text-gray-100 font-sans antialiased">
<div id="app" class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-dark-800 border-r border-dark-600 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="flex flex-col h-full">
            <div class="p-6 border-b border-dark-600">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-emerald-400 flex items-center justify-center font-bold text-dark-900">A</div>
                    <div>
                        <h1 class="font-bold text-white"><?= e($gymNombre) ?></h1>
                        <p class="text-xs text-gray-500">Panel administrativo</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <?php
                $nav = [
                    ['url' => 'dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard', 'all' => true],
                    ['url' => 'clientes', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Clientes', 'all' => true],
                    ['url' => 'pagos', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'label' => 'Registrar pago', 'all' => true],
                    ['url' => 'mensualidades', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Mensualidades', 'all' => true],
                ];
                if (is_admin()) {
                    $nav = array_merge($nav, [
                        ['url' => 'usuarios', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Usuarios', 'admin' => true],
                        ['url' => 'bitacora', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Bitácora', 'admin' => true],
                        ['url' => 'configuracion', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'Configuración', 'admin' => true],
                    ]);
                }
                foreach ($nav as $item):
                    $active = str_contains($currentPath, $item['url']);
                ?>
                <a href="<?= app_url($item['url']) ?>" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all <?= $active ? 'bg-accent/10 text-accent border border-accent/20' : 'text-gray-400 hover:bg-dark-700 hover:text-white' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"/></svg>
                    <?= e($item['label']) ?>
                </a>
                <?php endforeach; ?>
            </nav>
            <div class="p-4 border-t border-dark-600">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-9 h-9 rounded-full bg-dark-600 flex items-center justify-center text-accent font-semibold text-sm">
                        <?= strtoupper(substr($user['nombre'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate"><?= e($user['nombre'] . ' ' . ($user['apellido'] ?? '')) ?></p>
                        <p class="text-xs text-gray-500 truncate"><?= e($user['rol_nombre'] ?? $user['rol_slug']) ?></p>
                    </div>
                </div>
                <a href="<?= app_url('logout') ?>" class="mt-2 flex items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Cerrar sesión
                </a>
            </div>
        </div>
    </aside>
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden"></div>

    <main class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 bg-dark-900/80 backdrop-blur-xl border-b border-dark-600 px-4 lg:px-8 py-4">
            <div class="flex items-center justify-between gap-4">
                <button id="menu-toggle" class="lg:hidden p-2 rounded-lg hover:bg-dark-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h2 class="text-xl font-semibold text-white"><?= e($title ?? '') ?></h2>
                <div class="flex items-center gap-3">
                    <?php if (is_admin()): ?>
                    <a href="<?= app_url('reportes/pagos') ?>" class="hidden sm:flex items-center gap-2 px-4 py-2 text-sm bg-dark-700 hover:bg-dark-600 rounded-lg border border-dark-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Exportar
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <div class="flex-1 p-4 lg:p-8 overflow-auto">
            <?php partial('flash'); ?>
            <?= $content ?? '' ?>
        </div>
    </main>
</div>

<div id="toast-container" class="fixed bottom-4 right-4 z-[100] space-y-2"></div>
<div id="loader" class="fixed inset-0 bg-dark-900/80 backdrop-blur-sm z-[200] hidden items-center justify-center">
    <div class="w-12 h-12 border-4 border-accent/30 border-t-accent rounded-full animate-spin"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= asset_url('js/app.js') ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
