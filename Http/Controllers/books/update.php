<?php

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;
use Http\Forms\BookForm;

$db = App::resolve(Database::class);

$book = $db->query(
    'SELECT * FROM books WHERE id = :id',
    ['id' => (int) ($_POST['id'] ?? 0)]
)->findOrFail();

authorize((int) $book['user_id'] === current_user_id());

$form = BookForm::validate($_POST);
$data = $form->sanitized();

$db->query(
    'UPDATE books
     SET title = :title,
         author = :author,
         published_year = :published_year,
         status = :status,
         rating = :rating,
         notes = :notes,
         updated_at = CURRENT_TIMESTAMP
     WHERE id = :id AND user_id = :user_id',
    [
        'id' => (int) $book['id'],
        'user_id' => current_user_id(),
        'title' => $data['title'],
        'author' => $data['author'],
        'published_year' => $data['published_year'],
        'status' => $data['status'],
        'rating' => $data['rating'],
        'notes' => $data['notes'],
    ]
);

Session::flash('success', 'Book details updated.');

redirect('/book?id=' . (int) $book['id']);
