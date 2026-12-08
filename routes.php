<?php

declare(strict_types=1);

/** @var \Core\Router $router */
$router->get('/', 'index.php');
$router->get('/about', 'about.php');

$router->get('/books', 'books/index.php')->only('auth');
$router->get('/books/create', 'books/create.php')->only('auth');
$router->post('/books', 'books/store.php')->only('auth');
$router->get('/book', 'books/show.php')->only('auth');
$router->get('/books/edit', 'books/edit.php')->only('auth');
$router->patch('/book', 'books/update.php')->only('auth');
$router->delete('/book', 'books/destroy.php')->only('auth');

$router->get('/register', 'registration/create.php')->only('guest');
$router->post('/register', 'registration/store.php')->only('guest');

$router->get('/login', 'session/create.php')->only('guest');
$router->post('/session', 'session/store.php')->only('guest');
$router->delete('/session', 'session/destroy.php')->only('auth');
