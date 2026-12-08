<?php

/*
|--------------------------------------------------------------------------
| Registration Form Controller (Http/Controllers/registration/create.php)
|--------------------------------------------------------------------------
| Renders the sign-up form for guests, passing any flashed validation errors.
*/

declare(strict_types=1);

use Core\Session;

view('registration/create.view.php', [
    'heading' => 'Create Account',
    'errors' => Session::get('errors', []),
]);
