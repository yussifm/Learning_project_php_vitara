<?php

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;
use Http\Forms\BookForm;

$form = BookForm::validate($_POST);
$data = $form->sanitized();

$db = App::resolve(Database::class);

$db->query(
    'INSERT INTO books (user_id, title, author, published_year, status, rating, notes)
     VALUES (:user_id, :title, :author, :published_year, :status, :rating, :notes)',
    [
        'user_id' => current_user_id(),
        'title' => $data['title'],
        'author' => $data['author'],
        'published_year' => $data['published_year'],
        'status' => $data['status'],
        'rating' => $data['rating'],
        'notes' => $data['notes'],
    ]
);

Session::flash('success', 'Book added to your reading shelf.');

redirect('/books');
