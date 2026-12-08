<?php

/*
|--------------------------------------------------------------------------
| Log In Controller (Http/Controllers/session/store.php)
|--------------------------------------------------------------------------
| Validates the login form, checks credentials via Core\Authenticator, and
| either flashes a generic error (to avoid leaking which field failed) or logs in.
*/

declare(strict_types=1);

use Core\Authenticator;
use Http\Forms\LoginForm;

// Step 1: Validate input syntax (valid email format, non-empty password).
$form = LoginForm::validate([
    'email' => $_POST['email'] ?? '',
    'password' => $_POST['password'] ?? '',
]);

// Step 2: Check credentials against the users table with password_verify().
$signedIn = (new Authenticator())->attempt(
    strtolower(trim((string) $_POST['email'])),
    (string) $_POST['password']
);

// Use a deliberately combined message so attackers cannot enumerate valid emails.
if (!$signedIn) {
    $form->error('email', 'No matching account found for that email address and password.')->throw();
}

redirect('/books');
