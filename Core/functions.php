<?php

declare(strict_types=1);

use Core\Response;
use Core\Session;

function dd(mixed $value): never
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die();
}

/**
 * Escape untrusted output before rendering inside HTML templates.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function urlIs(string $value): bool
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    return $currentPath === $value;
}

function abort(int $code = Response::NOT_FOUND): never
{
    http_response_code($code);

    $errorView = base_path("views/{$code}.php");
    if (file_exists($errorView)) {
        require $errorView;
    } else {
        echo "HTTP {$code}";
    }

    exit();
}

function authorize(bool $condition, int $status = Response::FORBIDDEN): void
{
    if (!$condition) {
        abort($status);
    }
}

function base_path(string $path = ''): string
{
    $root = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__) . '/';

    return $root . ltrim($path, '/');
}

/**
 * Render a view template with extracted variables.
 */
function view(string $path, array $attributes = []): void
{
    extract($attributes);

    require base_path('views/' . $path);
}

function redirect(string $path): never
{
    header("Location: {$path}");
    exit();
}

function old(string $key, mixed $default = ''): mixed
{
    $oldInput = Session::get('old', []);

    return $oldInput[$key] ?? $default;
}

function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;

    return is_array($user) ? $user : null;
}

function current_user_id(): ?int
{
    $user = current_user();

    return isset($user['id']) ? (int) $user['id'] : null;
}

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submitted = $_POST['_csrf'] ?? '';
    $expected = $_SESSION['_csrf'] ?? '';

    if (!is_string($submitted) || !is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
        abort(Response::FORBIDDEN);
    }
}

function status_label(string $status): string
{
    return match ($status) {
        'reading' => 'Reading',
        'finished' => 'Finished',
        default => 'Want to Read',
    };
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'reading' => 'badge-reading',
        'finished' => 'badge-finished',
        default => 'badge-want',
    };
}

/**
 * Render accessible inline SVG stars for a 1-5 rating without emojis.
 */
function render_stars(?int $rating): string
{
    if ($rating === null || $rating < 1) {
        return '<span class="meta-muted">Unrated</span>';
    }

    $clamped = min(5, max(1, $rating));
    $stars = '<span class="rating-stars" aria-label="' . $clamped . ' out of 5 stars">';

    for ($i = 1; $i <= 5; $i++) {
        $filledClass = $i <= $clamped ? 'star-filled' : 'star-empty';
        $stars .= '<svg class="star-icon ' . $filledClass . '" viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">'
            . '<path d="M10 1.8l2.47 5.01 5.53.8-4 3.9.94 5.51L10 14.42l-4.94 2.6.94-5.51-4-3.9 5.53-.8L10 1.8z"/>'
            . '</svg>';
    }

    $stars .= '<span class="rating-numeric">' . $clamped . '/5</span></span>';

    return $stars;
}

/**
 * Load key=value pairs from a local .env file without overriding existing env vars.
 */
function load_env(string $filePath): void
{
    if (!is_file($filePath) || !is_readable($filePath)) {
        return;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }

        [$name, $value] = explode('=', $trimmed, 2);
        $name = trim($name);
        $value = trim($value);

        if ($name === '' || getenv($name) !== false) {
            continue;
        }

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        putenv("{$name}={$value}");
        $_ENV[$name] = $value;
    }
}
