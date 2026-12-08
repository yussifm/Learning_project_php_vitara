<?php

/*
|--------------------------------------------------------------------------
| Store Book Controller (Http/Controllers/books/store.php)
|--------------------------------------------------------------------------
| Handles POST /books: validates input via BookForm, inserts a new row linked
| to current_user_id(), flashes a confirmation message, and redirects (PRG).
*/

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;
use Http\Forms\BookForm;

// Validate $_POST; throws ValidationException (caught in public/index.php) on failure.
$form = BookForm::validate($_POST);
$data = $form->sanitized();

$db = App::resolve(Database::class);

// Insert with bound :named parameters so user text can never break SQL syntax.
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

// Flash a one-time success message and redirect so browser refresh won't duplicate the book.
Session::flash('success', 'Book added to your reading shelf.');

redirect('/books');
