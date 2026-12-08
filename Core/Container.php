<?php

/*
|--------------------------------------------------------------------------
| Service Container (Core/Container.php)
|--------------------------------------------------------------------------
| A lightweight dependency registry: bind a factory closure under a key
| (like Database::class) and resolve it later on demand.
*/

declare(strict_types=1);

namespace Core;

use Exception;

class Container
{
    /**
     * Stores "service name => builder function" pairs.
     *
     * @var array<string, callable>
     */
    protected array $bindings = [];

    /**
     * Register a recipe (callable) for constructing a dependency.
     */
    public function bind(string $key, callable $resolver): void
    {
        $this->bindings[$key] = $resolver;
    }

    /**
     * Build and return the requested dependency, or throw if it was never bound.
     */
    public function resolve(string $key): mixed
    {
        if (!array_key_exists($key, $this->bindings)) {
            throw new Exception("No matching binding found for {$key}");
        }

        // Retrieve the closure stored under $key and invoke it with ().
        $resolver = $this->bindings[$key];

        return $resolver();
    }
}
