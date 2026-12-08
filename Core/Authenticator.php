<?php

/*
|--------------------------------------------------------------------------
| User Authenticator (Core/Authenticator.php)
|--------------------------------------------------------------------------
| Handles verifying login credentials against the users table, regenerating
| the session ID to stop session fixation, and logging the user out cleanly.
*/

declare(strict_types=1);

namespace Core;

class Authenticator
{
    /**
     * Attempt to sign in with an email and plain-text password.
     * Returns true on success or false if the email or password is invalid.
     */
    public function attempt(string $email, string $password): bool
    {
        // Look up the user by email using a bound parameter (prevents SQL injection).
        $user = App::resolve(Database::class)
            ->query('SELECT * FROM users WHERE email = :email', ['email' => trim($email)])
            ->find();

        if ($user === false) {
            return false;
        }

        // Compare the submitted password against the stored Bcrypt hash safely.
        if (!password_verify($password, (string) $user['password'])) {
            return false;
        }

        $this->login($user);

        return true;
    }

    /**
     * Mark the given user record as signed in inside $_SESSION.
     */
    public function login(array $user): void
    {
        // Issue a brand-new session ID on login so an attacker cannot hijack a pre-login session ID.
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        // Store only safe public profile fields in the session (never store the password hash).
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
        ];
    }

    /**
     * End the current user's authenticated session.
     */
    public function logout(): void
    {
        Session::destroy();
    }
}
