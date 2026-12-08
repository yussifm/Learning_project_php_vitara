<?php

declare(strict_types=1);

use Core\Authenticator;
use Http\Forms\LoginForm;

$form = LoginForm::validate([
    'email' => $_POST['email'] ?? '',
    'password' => $_POST['password'] ?? '',
]);

$signedIn = (new Authenticator())->attempt(
    strtolower(trim((string) $_POST['email'])),
    (string) $_POST['password']
);

if (!$signedIn) {
    $form->error('email', 'No matching account found for that email address and password.')->throw();
}

redirect('/books');
