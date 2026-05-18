<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva contraseña</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
</head>
<body class="min-h-screen bg-[#0a0a0b] flex items-center justify-center p-4">
    <form method="POST" action="<?= app_url('reset-password') ?>" class="w-full max-w-md bg-[#111113] border border-[#242428] rounded-2xl p-8 space-y-5">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <h1 class="text-xl font-bold text-white">Nueva contraseña</h1>
        <input type="password" name="password" required minlength="6" class="input-field" placeholder="Nueva contraseña">
        <input type="password" name="password_confirm" required class="input-field" placeholder="Confirmar contraseña">
        <button type="submit" class="btn-primary w-full">Actualizar</button>
    </form>
</body>
</html>
