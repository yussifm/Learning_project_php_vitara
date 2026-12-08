<?php

/*
|--------------------------------------------------------------------------
| Middleware Dispatcher (Core/Middleware/Middleware.php)
|--------------------------------------------------------------------------
| Maps short route middleware keys ('auth', 'guest') to their handler classes
| and executes them before a controller runs.
*/

declare(strict_types=1);

namespace Core\Middleware;

use Exception;

class Middleware
{
    /**
     * Lookup table linking middleware names in routes.php to concrete classes.
     *
     * @var array<string, class-string>
     */
    public const array MAP = [
        'guest' => Guest::class,
        'auth' => Auth::class,
    ];

    /**
     * Resolve and execute the requested middleware, or do nothing if null.
     */
    public static function resolve(?string $key): void
    {
        if ($key === null) {
            return;
        }

        $middleware = static::MAP[$key] ?? null;

        if ($middleware === null) {
            throw new Exception("No matching middleware found for key '{$key}'.");
        }

        // Instantiate the matched class dynamically and run its handle() check.
        (new $middleware())->handle();
    }
}
