<?php

/*
|--------------------------------------------------------------------------
| Create Book Form Controller (Http/Controllers/books/create.php)
|--------------------------------------------------------------------------
| Displays the empty "Add a Book" form and passes any flashed validation errors.
*/

declare(strict_types=1);

use Core\Session;

view('books/create.view.php', [
    'heading' => 'Add a Book',
    'errors' => Session::get('errors', []),
]);
