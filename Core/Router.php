<?php

declare(strict_types=1);

namespace Core;

use Core\Middleware\Middleware;

class Router
{
    /** @var array<int, array{uri: string, controller: string, method: string, middleware: ?string}> */
    protected array $routes = [];

    public function add(string $method, string $uri, string $controller): self
    {
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => strtoupper($method),
            'middleware' => null,
        ];

        return $this;
    }

    public function get(string $uri, string $controller): self
    {
        return $this->add('GET', $uri, $controller);
    }

    public function post(string $uri, string $controller): self
    {
        return $this->add('POST', $uri, $controller);
    }

    public function delete(string $uri, string $controller): self
    {
        return $this->add('DELETE', $uri, $controller);
    }

    public function patch(string $uri, string $controller): self
    {
        return $this->add('PATCH', $uri, $controller);
    }

    public function put(string $uri, string $controller): self
    {
        return $this->add('PUT', $uri, $controller);
    }

    public function only(string $key): self
    {
        $lastIndex = array_key_last($this->routes);
        if ($lastIndex !== null) {
            $this->routes[$lastIndex]['middleware'] = $key;
        }

        return $this;
    }

    public function route(string $uri, string $method): mixed
    {
        $normalizedMethod = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $normalizedMethod) {
                if ($normalizedMethod !== 'GET') {
                    verify_csrf();
                }

                Middleware::resolve($route['middleware']);

                return require base_path('Http/Controllers/' . $route['controller']);
            }
        }

        abort(Response::NOT_FOUND);
    }

    public function previousUrl(): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $parts = parse_url($referer);

        if (!is_array($parts) || empty($parts['path'])) {
            return '/';
        }

        $path = $parts['path'];
        if (!empty($parts['query'])) {
            $path .= '?' . $parts['query'];
        }

        return $path;
    }
}
