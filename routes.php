<?php

/*
|--------------------------------------------------------------------------
| Application Routes (routes.php)
|--------------------------------------------------------------------------
| Maps each URL path + HTTP method pair to a dedicated controller file.
| Notice how ->only('auth') and ->only('guest') attach middleware per route.
*/

declare(strict_types=1);

/** @var \Core\Router $router */

// Public pages accessible to everyone (signed in or guest).
$router->get('/', 'index.php');
$router->get('/about', 'about.php');

// Book shelf CRUD routes (following resourceful naming conventions).
// All of these require a signed-in user via the 'auth' middleware.
$router->get('/books', 'books/index.php')->only('auth');         // List & filter all books.
$router->get('/books/create', 'books/create.php')->only('auth'); // Show the "Add Book" form.
$router->post('/books', 'books/store.php')->only('auth');        // Save a newly submitted book.
$router->get('/book', 'books/show.php')->only('auth');           // Show a single book's details.
$router->get('/books/edit', 'books/edit.php')->only('auth');     // Show the "Edit Book" form.
$router->patch('/book', 'books/update.php')->only('auth');       // Apply edits to an existing book.
$router->delete('/book', 'books/destroy.php')->only('auth');     // Delete a book from the shelf.

// Registration routes are restricted to guests (logged-in users redirect to /books).
$router->get('/register', 'registration/create.php')->only('guest'); // Show sign-up form.
$router->post('/register', 'registration/store.php')->only('guest'); // Create new user account.

// Login & logout modeled as a "session" resource:
// Logging in creates a session (POST /session); logging out destroys it (DELETE /session).
$router->get('/login', 'session/create.php')->only('guest');
$router->post('/session', 'session/store.php')->only('guest');
$router->delete('/session', 'session/destroy.php')->only('auth');
