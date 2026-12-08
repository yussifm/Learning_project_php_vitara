<?php

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$book = $db->query(
    'SELECT * FROM books WHERE id = :id',
    ['id' => (int) ($_POST['id'] ?? 0)]
)->findOrFail();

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
