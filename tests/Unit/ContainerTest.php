<?php

declare(strict_types=1);

use Core\Container;

it('binds and resolves a dependency from the container', function () {
    $container = new Container();
    $container->bind('greeting', fn (): string => 'Hello from the service container');

    expect($container->resolve('greeting'))->toBe('Hello from the service container');
});

it('throws an exception when resolving an unbound key', function () {
    $container = new Container();

    expect(fn () => $container->resolve('missing.service'))
        ->toThrow(Exception::class, 'No matching binding found for missing.service');
});
