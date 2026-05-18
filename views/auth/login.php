<?php try { $config = (new ConfigModel())->all(); } catch (Throwable) { $config = ['gym_nombre' => APP_NAME]; } ?>
<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | <?= e($config['gym_nombre'] ?? APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background:#0a0a0b;color:#fff;font-family:Inter,sans-serif">
    <section class="w-full max-w-md">
        <header class="text-center mb-8">
            <span class="inline-flex w-16 h-16 rounded-2xl items-center justify-center text-2xl font-bold mb-4" style="background:linear-gradient(135deg,#00d4aa,#34d399);color:#0a0a0b">A</span>
            <h1 class="text-2xl font-bold"><?= e($config['gym_nombre'] ?? APP_NAME) ?></h1>
            <p class="text-gray-500 mt-1">Sistema de gestión administrativa</p>
        </header>
        <?php partial('flash'); ?>
        <form method="POST" action="<?= app_url('login') ?>" class="rounded-2xl p-8 space-y-5" style="background:#111113;border:1px solid #242428">
            <?= csrf_field() ?>
            <p><label class="block text-sm text-gray-400 mb-2">Correo electrónico</label>
            <input type="email" name="email" required class="input-field" placeholder="admin@gym.com"></p>
            <p><label class="block text-sm text-gray-400 mb-2">Contraseña</label>
            <input type="password" name="password" required class="input-field"></p>
            <label class="flex items-center gap-2 text-sm text-gray-400"><input type="checkbox" name="remember"> Recordarme</label>
            <button type="submit" class="btn-primary w-full">Iniciar sesión</button>
            <p class="text-center text-sm"><a href="<?= app_url('forgot-password') ?>" style="color:#00d4aa">¿Olvidaste tu contraseña?</a></p>
        </form>
        <p class="text-center text-xs text-gray-600 mt-6">Demo: admin@gym.com / Admin123!</p>
    </section>
</body>
</html>
