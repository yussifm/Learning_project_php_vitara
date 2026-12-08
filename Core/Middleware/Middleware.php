<?php

declare(strict_types=1);

namespace Core\Middleware;

use Exception;

class Middleware
{
    /** @var array<string, class-string> */
    public const array MAP = [
        'guest' => Guest::class,
        'auth' => Auth::class,
    ];

    public static function resolve(?string $key): void
    {
        if ($key === null) {
            return;
        }

        $middleware = static::MAP[$key] ?? null;

        if ($middleware === null) {
            throw new Exception("No matching middleware found for key '{$key}'.");
        }

        (new $middleware())->handle();
    }
}
