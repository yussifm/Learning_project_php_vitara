<?php

/*
|--------------------------------------------------------------------------
| Service Container Unit Tests (tests/Unit/ContainerTest.php)
|--------------------------------------------------------------------------
| Verifies that Core\Container resolves bound factory closures and throws
| a clear exception when asked for an unregistered service key.
*/

declare(strict_types=1);

use Core\Container;

it('binds and resolves a dependency from the container', function () {
    $container = new Container();

    // Register a simple builder closure under the key 'greeting'.
    $container->bind('greeting', fn (): string => 'Hello from the service container');

    // Resolving 'greeting' executes the closure and returns its value.
    expect($container->resolve('greeting'))->toBe('Hello from the service container');
});

it('throws an exception when resolving an unbound key', function () {
    $container = new Container();

    // Expect the closure to throw Exception with the exact missing key message.
    expect(fn () => $container->resolve('missing.service'))
        ->toThrow(Exception::class, 'No matching binding found for missing.service');
});
