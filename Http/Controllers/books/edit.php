<?php

/*
|--------------------------------------------------------------------------
| Edit Book Form Controller (Http/Controllers/books/edit.php)
|--------------------------------------------------------------------------
| Loads an existing book by ?id=..., verifies ownership, and renders the form
| pre-populated with the saved values (or flashed old input after an error).
*/

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$book = $db->query(
    'SELECT * FROM books WHERE id = :id',
    ['id' => (int) ($_GET['id'] ?? 0)]
)->findOrFail();

// Prevent users from opening the edit page for someone else's book.
authorize((int) $book['user_id'] === current_user_id());

view('books/edit.view.php', [
    'heading' => 'Edit Book',
    'book' => $book,
    'errors' => Session::get('errors', []),
]);
