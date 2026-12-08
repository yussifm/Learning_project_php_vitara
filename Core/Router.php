<?php

/*
|--------------------------------------------------------------------------
| Custom HTTP Router (Core/Router.php)
|--------------------------------------------------------------------------
| Stores the application's routes, applies optional middleware ('auth'/'guest'),
| verifies CSRF tokens on write requests, and requires the matching controller.
*/

declare(strict_types=1);

namespace Core;

use Core\Middleware\Middleware;

class Router
{
    /**
     * List of registered route definitions.
     *
     * @var array<int, array{uri: string, controller: string, method: string, middleware: ?string}>
     */
    protected array $routes = [];

    /**
     * Append a route entry and return $this so callers can chain ->only(...).
     */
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

    /**
     * Attach a middleware key (e.g. 'auth' or 'guest') to the most recently added route.
     */
    public function only(string $key): self
    {
        $lastIndex = array_key_last($this->routes);
        if ($lastIndex !== null) {
            $this->routes[$lastIndex]['middleware'] = $key;
        }

        return $this;
    }

    /**
     * Find the route matching the request URI and HTTP method, run security checks,
     * and execute its controller file.
     */
    public function route(string $uri, string $method): mixed
    {
        $normalizedMethod = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $normalizedMethod) {
                // Every state-changing request (POST, PATCH, PUT, DELETE) must include a valid CSRF token.
                if ($normalizedMethod !== 'GET') {
                    verify_csrf();
                }

                // Run 'auth' or 'guest' guard before loading the controller.
                Middleware::resolve($route['middleware']);

                return require base_path('Http/Controllers/' . $route['controller']);
            }
        }

        // No route matched: respond with HTTP 404 Not Found.
        abort(Response::NOT_FOUND);
    }

    /**
     * Safely extract the previous relative path + query string from HTTP_REFERER
     * so validation errors redirect back to the form without enabling open redirects.
     */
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
