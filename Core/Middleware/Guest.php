<?php

declare(strict_types=1);

namespace Core\Middleware;

class Guest
{
    public function handle(): void
    {
        if (isset($_SESSION['user'])) {
            redirect('/books');
        }
    }
}
