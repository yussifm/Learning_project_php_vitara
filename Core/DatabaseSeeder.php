<?php

declare(strict_types=1);

namespace Core;

class DatabaseSeeder
{
    /**
     * Ensure schema tables exist and seed realistic sample records on first run.
     */
    public static function ensureReady(Database $db, string $driver): void
    {
        $schemaFile = $driver === 'mysql'
            ? base_path('database/schema.mysql.sql')
            : base_path('database/schema.sqlite.sql');

        $sql = file_get_contents($schemaFile);
        if ($sql !== false) {
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
                $db->execRaw($statement . ';');
            }
        }

        $row = $db->query('SELECT COUNT(*) AS total FROM users')->find();
        if ((int) ($row['total'] ?? 0) > 0) {
            return;
        }

        $db->query(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)',
            [
                'name' => 'Maya Lin',
                'email' => 'demo@readingroom.app',
                'password' => password_hash('password123', PASSWORD_BCRYPT),
            ]
        );

        $userId = (int) $db->lastInsertId();

        $sampleBooks = [
            [
                'title' => 'Project Hail Mary',
                'author' => 'Andy Weir',
                'published_year' => 2021,
                'status' => 'finished',
                'rating' => 5,
                'notes' => 'Clever problem-solving under pressure. Every chapter introduces a clear scientific constraint and resolves it with patience.',
            ],
            [
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'published_year' => 2017,
                'status' => 'reading',
                'rating' => 5,
                'notes' => 'Currently working through chapter 7 on transactions and isolation levels. Clear mental models for reliability.',
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'published_year' => 2019,
                'status' => 'finished',
                'rating' => 4,
                'notes' => 'Strong reminder to keep abstractions small, avoid duplication, and build tracer bullets early.',
            ],
            [
                'title' => 'Do Androids Dream of Electric Sheep?',
                'author' => 'Philip K. Dick',
                'published_year' => 1968,
                'status' => 'want_to_read',
                'rating' => null,
                'notes' => 'Queued for weekend reading after finishing my current technical book.',
            ],
        ];

        foreach ($sampleBooks as $book) {
            $db->query(
                'INSERT INTO books (user_id, title, author, published_year, status, rating, notes)
                 VALUES (:user_id, :title, :author, :published_year, :status, :rating, :notes)',
                [
                    'user_id' => $userId,
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'published_year' => $book['published_year'],
                    'status' => $book['status'],
                    'rating' => $book['rating'],
                    'notes' => $book['notes'],
                ]
            );
        }
    }
}
