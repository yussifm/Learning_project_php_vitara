<?php

/*
|--------------------------------------------------------------------------
| Authenticated Route Guard (Core/Middleware/Auth.php)
|--------------------------------------------------------------------------
| Protects routes marked ->only('auth') by redirecting unauthenticated
| visitors to the sign-in page before the controller executes.
*/

declare(strict_types=1);

namespace Core\Middleware;

class Auth
{
    public function handle(): void
    {
        // If no user array exists in the session, stop and redirect to /login.
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }
    }
}
