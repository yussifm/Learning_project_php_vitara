<?php

/*
|--------------------------------------------------------------------------
| Home Controller (Http/Controllers/index.php)
|--------------------------------------------------------------------------
| Ensures the database is initialized on first visit and, when a user is
| signed in, computes reading summary stats and their active reading list.
*/

declare(strict_types=1);

use Core\App;
use Core\Database;

// Resolving Database::class also triggers DatabaseSeeder::ensureReady() on first run.
$db = App::resolve(Database::class);

// Default dashboard summary counts for guests or users with zero books.
$stats = [
    'total' => 0,
    'reading' => 0,
    'finished' => 0,
    'want_to_read' => 0,
];
$currentlyReading = [];

$userId = current_user_id();
if ($userId !== null) {
    // Fetch only books belonging to the signed-in user, newest updates first.
    $books = $db->query(
        'SELECT * FROM books WHERE user_id = :user_id ORDER BY updated_at DESC, id DESC',
        ['user_id' => $userId]
    )->get();

    // Count books in each status using array_filter() and PHP arrow functions (fn).
    $stats['total'] = count($books);
    $stats['reading'] = count(array_filter($books, fn (array $b): bool => $b['status'] === 'reading'));
    $stats['finished'] = count(array_filter($books, fn (array $b): bool => $b['status'] === 'finished'));
    $stats['want_to_read'] = count(array_filter($books, fn (array $b): bool => $b['status'] === 'want_to_read'));

    // Re-index the filtered "currently reading" subset with array_values().
    $currentlyReading = array_values(array_filter(
        $books,
        fn (array $b): bool => $b['status'] === 'reading'
    ));
}

// Hand prepared variables over to the home view template.
view('index.view.php', [
    'heading' => 'Home',
    'stats' => $stats,
    'currentlyReading' => $currentlyReading,
]);
