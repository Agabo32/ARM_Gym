<?php
declare(strict_types=1);

class AuthMiddleware
{
    public function handle(): void
    {
        Auth::requireAuth();
    }
}
