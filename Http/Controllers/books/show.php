<?php

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;

$db = App::resolve(Database::class);

$book = $db->query(
    'SELECT * FROM books WHERE id = :id',
    ['id' => (int) ($_GET['id'] ?? 0)]
)->findOrFail();

authorize((int) $book['user_id'] === current_user_id());

view('books/show.view.php', [
    'heading' => (string) $book['title'],
    'book' => $book,
    'flashSuccess' => Session::get('success'),
]);
