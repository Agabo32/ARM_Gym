<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background:#0a0a0b;color:#fff">
    <section class="w-full max-w-md">
        <?php partial('flash'); ?>
        <form method="POST" action="<?= app_url('forgot-password') ?>" class="rounded-2xl p-8 space-y-5" style="background:#111113;border:1px solid #242428">
            <?= csrf_field() ?>
            <h1 class="text-xl font-bold">Recuperar contraseña</h1>
            <p class="text-gray-500 text-sm">Ingresa tu correo para recibir el enlace.</p>
            <input type="email" name="email" required class="input-field" placeholder="correo@gym.com">
            <button type="submit" class="btn-primary w-full">Enviar</button>
            <a href="<?= app_url('login') ?>" class="block text-center text-sm" style="color:#00d4aa">Volver al login</a>
        </form>
    </section>
</body>
</html>
