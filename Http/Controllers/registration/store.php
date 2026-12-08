<?php

declare(strict_types=1);

use Core\App;
use Core\Authenticator;
use Core\Database;
use Core\Session;
use Http\Forms\RegistrationForm;

$form = RegistrationForm::validate($_POST);

$name = trim((string) $_POST['name']);
$email = strtolower(trim((string) $_POST['email']));
$password = (string) $_POST['password'];

$db = App::resolve(Database::class);
$existingUser = $db->query('SELECT id FROM users WHERE email = :email', ['email' => $email])->find();

if ($existingUser !== false) {
    $form->error('email', 'An account with this email already exists.')->throw();
}

$db->query(
    'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)',
    [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_BCRYPT),
    ]
);

(new Authenticator())->login([
    'id' => (int) $db->lastInsertId(),
    'name' => $name,
    'email' => $email,
]);

Session::flash('success', 'Welcome to Shelfmark. Your reading shelf is ready.');

redirect('/books');
