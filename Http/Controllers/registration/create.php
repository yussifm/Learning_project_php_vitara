<?php

declare(strict_types=1);

use Core\Session;

view('registration/create.view.php', [
    'heading' => 'Create Account',
    'errors' => Session::get('errors', []),
]);
