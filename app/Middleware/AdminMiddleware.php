<?php
declare(strict_types=1);

class AdminMiddleware
{
    public function handle(): void
    {
        Auth::requireAdmin();
    }
}
