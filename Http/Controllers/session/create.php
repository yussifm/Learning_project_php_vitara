<?php

declare(strict_types=1);

use Core\Session;

view('session/create.view.php', [
    'heading' => 'Sign In',
    'errors' => Session::get('errors', []),
]);
