<?php

/*
|--------------------------------------------------------------------------
| Static Container Facade (Core/App.php)
|--------------------------------------------------------------------------
| Gives controllers an easy static shortcut—App::resolve(Database::class)—so
| they do not have to pass the $container variable around manually.
*/

declare(strict_types=1);

namespace Core;

class App
{
    // Holds the single Container instance configured in bootstrap.php.
    protected static Container $container;

    public static function setContainer(Container $container): void
    {
        static::$container = $container;
    }

    public static function container(): Container
    {
        return static::$container;
    }

    public static function bind(string $key, callable $resolver): void
    {
        static::container()->bind($key, $resolver);
    }

    public static function resolve(string $key): mixed
    {
        return static::container()->resolve($key);
    }
}
