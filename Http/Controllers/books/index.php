<?php

/*
|--------------------------------------------------------------------------
| Books Index Controller (Http/Controllers/books/index.php)
|--------------------------------------------------------------------------
| Lists the signed-in user's reading shelf, computes status tab counts,
| and filters results by ?status=... and ?q=... search terms.
*/

declare(strict_types=1);

use Core\App;
use Core\Database;
use Core\Session;
use Http\Forms\BookForm;

$db = App::resolve(Database::class);

// Query all books owned by the authenticated user.
$allBooks = $db->query(
    'SELECT * FROM books WHERE user_id = :user_id ORDER BY updated_at DESC, id DESC',
    ['user_id' => current_user_id()]
)->get();

// Compute badge counts for each filter tab in one pass in memory.
$counts = [
    'all' => count($allBooks),
    'reading' => count(array_filter($allBooks, fn (array $book): bool => $book['status'] === 'reading')),
    'want_to_read' => count(array_filter($allBooks, fn (array $book): bool => $book['status'] === 'want_to_read')),
    'finished' => count(array_filter($allBooks, fn (array $book): bool => $book['status'] === 'finished')),
];

// Whitelist the ?status= query parameter so arbitrary strings default safely to 'all'.
$activeStatus = (string) ($_GET['status'] ?? 'all');
if (!in_array($activeStatus, BookForm::STATUSES, true)) {
    $activeStatus = 'all';
}

$searchQuery = trim((string) ($_GET['q'] ?? ''));

// Filter books with a closure using "use (...)" to import outer variables into scope.
$filteredBooks = array_values(array_filter($allBooks, function (array $book) use ($activeStatus, $searchQuery): bool {
    if ($activeStatus !== 'all' && $book['status'] !== $activeStatus) {
        return false;
    }

    if ($searchQuery !== '') {
        // stripos() performs a case-insensitive substring check on title and author.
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
