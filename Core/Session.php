<?php

/*
|--------------------------------------------------------------------------
| Session & Flash Data Manager (Core/Session.php)
|--------------------------------------------------------------------------
| Wraps PHP's $_SESSION superglobal and adds "flash" storage: temporary data
| (validation errors, old form values, success banners) that lasts for only
| one redirect cycle before Session::unflash() cleans it up.
*/

declare(strict_types=1);

namespace Core;

class Session
{
    public static function has(string $key): bool
    {
        return (bool) static::get($key);
    }

    /**
     * Store a persistent value in the user's session.
     */
    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Read from one-time flash data first, falling back to regular session data.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_flash'][$key] ?? $_SESSION[$key] ?? $default;
    }

    /**
     * Store temporary data that survives a single redirect and is then cleared.
     */
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    /**
     * Remove all temporary flash data at the end of the request.
     */
    public static function unflash(): void
    {
        unset($_SESSION['_flash']);
    }

    /**
     * Clear all variables from the current session array.
     */
    public static function flush(): void
    {
        $_SESSION = [];
    }

    /**
     * Fully log out: clear session memory, delete the server session, and expire the browser cookie.
     */
    public static function destroy(): void
    {
        static::flush();

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // Expire the session cookie in the browser by setting its timestamp in the past.
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
}
