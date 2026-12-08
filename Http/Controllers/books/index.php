<?php

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;
use Http\Forms\BookForm;

$db = App::resolve(Database::class);

$allBooks = $db->query(
    'SELECT * FROM books WHERE user_id = :user_id ORDER BY updated_at DESC, id DESC',
    ['user_id' => current_user_id()]
)->get();

$counts = [
    'all' => count($allBooks),
    'reading' => count(array_filter($allBooks, fn (array $book): bool => $book['status'] === 'reading')),
    'want_to_read' => count(array_filter($allBooks, fn (array $book): bool => $book['status'] === 'want_to_read')),
    'finished' => count(array_filter($allBooks, fn (array $book): bool => $book['status'] === 'finished')),
];

$activeStatus = (string) ($_GET['status'] ?? 'all');
if (!in_array($activeStatus, BookForm::STATUSES, true)) {
    $activeStatus = 'all';
}

$searchQuery = trim((string) ($_GET['q'] ?? ''));

$filteredBooks = array_values(array_filter($allBooks, function (array $book) use ($activeStatus, $searchQuery): bool {
    if ($activeStatus !== 'all' && $book['status'] !== $activeStatus) {
        return false;
    }

    if ($searchQuery !== '') {
        $matchesTitle = stripos((string) $book['title'], $searchQuery) !== false;
        $matchesAuthor = stripos((string) $book['author'], $searchQuery) !== false;

        return $matchesTitle || $matchesAuthor;
    }

    return true;
}));

view('books/index.view.php', [
    'heading' => 'My Reading Shelf',
    'books' => $filteredBooks,
    'counts' => $counts,
    'activeStatus' => $activeStatus,
    'searchQuery' => $searchQuery,
    'flashSuccess' => Session::get('success'),
]);
