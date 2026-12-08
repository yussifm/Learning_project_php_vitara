<?php

declare(strict_types=1);

use Core\Session;

view('books/create.view.php', [
    'heading' => 'Add a Book',
    'errors' => Session::get('errors', []),
]);
