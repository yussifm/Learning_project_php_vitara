<?php

/*
|--------------------------------------------------------------------------
| Guest-Only Route Guard (Core/Middleware/Guest.php)
|--------------------------------------------------------------------------
| Protects routes marked ->only('guest') (such as /login and /register)
| so already signed-in users are sent straight to their book shelf.
*/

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
