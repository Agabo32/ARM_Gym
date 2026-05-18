<?php foreach (flash_messages() as $flash): ?>
<div class="flash-msg mb-4 p-4 rounded-xl border <?= match($flash['type']) {
    'success' => 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400',
    'error' => 'bg-red-500/10 border-red-500/30 text-red-400',
    default => 'bg-blue-500/10 border-blue-500/30 text-blue-400',
} ?>">
    <?= e($flash['message']) ?>
</div>
<?php endforeach; ?>
<?php if (!empty($_SESSION['reset_link_dev'])): ?>
<div class="mb-4 p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm">
    <strong>DEV:</strong> <a href="<?= e($_SESSION['reset_link_dev']) ?>" class="underline"><?= e($_SESSION['reset_link_dev']) ?></a>
</div>
<?php unset($_SESSION['reset_link_dev']); endif; ?>
