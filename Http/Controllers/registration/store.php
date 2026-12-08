<?php

/*
|--------------------------------------------------------------------------
| Register User Controller (Http/Controllers/registration/store.php)
|--------------------------------------------------------------------------
| Validates registration fields, prevents duplicate email accounts, hashes
| the password with Bcrypt, signs the new user in immediately, and redirects.
*/

declare(strict_types=1);

use Core\App;
use Core\Authenticator;
use Core\Database;
use Core\Session;
use Http\Forms\RegistrationForm;

// Validate name, email, and password (minimum 8 chars) via RegistrationForm.
$form = RegistrationForm::validate($_POST);

$name = trim((string) $_POST['name']);
// Normalize emails to lowercase so "Maya@Example.com" and "maya@example.com" match.
$email = strtolower(trim((string) $_POST['email']));
$password = (string) $_POST['password'];

$db = App::resolve(Database::class);
$existingUser = $db->query('SELECT id FROM users WHERE email = :email', ['email' => $email])->find();

// If an account already uses this email, attach a friendly error and redirect back (PRG).
if ($existingUser !== false) {
    $form->error('email', 'An account with this email already exists.')->throw();
}

// Always hash passwords with password_hash(..., PASSWORD_BCRYPT)—never store plain text!
$db->query(
    'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)',
    [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_BCRYPT),
    ]
);

// Sign the newly created user in right away and regenerate their session ID.
(new Authenticator())->login([
    'id' => (int) $db->lastInsertId(),
    'name' => $name,
    'email' => $email,
]);

Session::flash('success', 'Welcome to Shelfmark. Your reading shelf is ready.');

redirect('/books');
