<?php

/*
|--------------------------------------------------------------------------
| Sign-In Form Controller (Http/Controllers/session/create.php)
|--------------------------------------------------------------------------
| Renders the login page and passes any flashed errors from failed attempts.
*/

declare(strict_types=1);

use Core\Session;

view('session/create.view.php', [
    'heading' => 'Sign In',
    'errors' => Session::get('errors', []),
]);
