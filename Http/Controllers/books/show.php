<?php

/*
|--------------------------------------------------------------------------
| Show Single Book Controller (Http/Controllers/books/show.php)
|--------------------------------------------------------------------------
| Loads one book by ?id=..., aborts 404 if missing, and aborts 403 if it
| belongs to another user (preventing Insecure Direct Object Reference / IDOR).
*/

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

// Cast ?id= to int and fetch the book, or show HTTP 404 if no row exists.
$book = $db->query(
    'SELECT * FROM books WHERE id = :id',
    ['id' => (int) ($_GET['id'] ?? 0)]
)->findOrFail();

// Ownership authorization: only the creator of this book may view it.
authorize((int) $book['user_id'] === current_user_id());

view('books/show.view.php', [
    'heading' => (string) $book['title'],
    'book' => $book,
    'flashSuccess' => Session::get('success'),
]);
