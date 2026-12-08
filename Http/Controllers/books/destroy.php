<?php

/*
|--------------------------------------------------------------------------
| Delete Book Controller (Http/Controllers/books/destroy.php)
|--------------------------------------------------------------------------
| Handles DELETE /book: confirms the book exists and belongs to the user,
| deletes the row from the database, flashes feedback, and redirects to /books.
*/

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$book = $db->query(
    'SELECT * FROM books WHERE id = :id',
    ['id' => (int) ($_POST['id'] ?? 0)]
)->findOrFail();

// Block deleting another user's book.
authorize((int) $book['user_id'] === current_user_id());

$db->query(
    'DELETE FROM books WHERE id = :id AND user_id = :user_id',
    [
        'id' => (int) $book['id'],
        'user_id' => current_user_id(),
    ]
);

Session::flash('success', 'Book removed from your shelf.');

redirect('/books');
