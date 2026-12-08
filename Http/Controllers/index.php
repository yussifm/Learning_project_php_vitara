<?php

declare(strict_types=1);

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$stats = [
    'total' => 0,
    'reading' => 0,
    'finished' => 0,
    'want_to_read' => 0,
];
$currentlyReading = [];

$userId = current_user_id();
if ($userId !== null) {
    $books = $db->query(
        'SELECT * FROM books WHERE user_id = :user_id ORDER BY updated_at DESC, id DESC',
        ['user_id' => $userId]
    )->get();

    $stats['total'] = count($books);
    $stats['reading'] = count(array_filter($books, fn (array $b): bool => $b['status'] === 'reading'));
    $stats['finished'] = count(array_filter($books, fn (array $b): bool => $b['status'] === 'finished'));
    $stats['want_to_read'] = count(array_filter($books, fn (array $b): bool => $b['status'] === 'want_to_read'));

    $currentlyReading = array_values(array_filter(
        $books,
        fn (array $b): bool => $b['status'] === 'reading'
    ));
}

view('index.view.php', [
    'heading' => 'Home',
    'stats' => $stats,
    'currentlyReading' => $currentlyReading,
]);
