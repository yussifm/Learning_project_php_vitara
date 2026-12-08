<?php

/*
|--------------------------------------------------------------------------
| Global Helper Functions (Core/functions.php)
|--------------------------------------------------------------------------
| Small, reusable utility functions available across controllers and views:
| XSS escaping, path resolution, authorization checks, CSRF tokens, and views.
*/

declare(strict_types=1);

use Core\Response;
use Core\Session;

/**
 * "Dump and Die": useful during development to inspect any variable and stop execution.
 */
function dd(mixed $value): never
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die();
}

/**
 * Escape untrusted output before rendering inside HTML templates.
 * Always wrap user-supplied strings in e() to prevent Cross-Site Scripting (XSS).
 * For example, "<script>" becomes "&lt;script&gt;" so the browser prints text, not code.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Check whether the current browser URL path matches a given path (used for active nav links).
 */
function urlIs(string $value): bool
{
    // Strip any query string (e.g., "?status=reading") so we compare just the path.
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    return $currentPath === $value;
}

/**
 * Stop the request with an HTTP error code (such as 403 or 404) and render a friendly error view.
 */
function abort(int $code = Response::NOT_FOUND): never
{
    // Tell the browser/client the exact HTTP status code.
    http_response_code($code);

    // Load a matching template like views/404.php or views/403.php if it exists.
    $errorView = base_path("views/{$code}.php");
    if (file_exists($errorView)) {
        require $errorView;
    } else {
        echo "HTTP {$code}";
    }

    // "never" return type means this function always terminates the script here.
    exit();
}

/**
 * Enforce an authorization rule (for example, checking that a user owns a book).
 * If $condition is false, abort immediately with HTTP 403 Forbidden.
 */
function authorize(bool $condition, int $status = Response::FORBIDDEN): void
{
    if (!$condition) {
        abort($status);
    }
}

/**
 * Build an absolute filesystem path starting from the project root directory.
 */
function base_path(string $path = ''): string
{
    // BASE_PATH is defined in public/index.php; the dirname(__DIR__) fallback supports CLI/Pest tests.
    $root = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__) . '/';

    return $root . ltrim($path, '/');
}

/**
 * Render a view template and pass variables into it cleanly.
 */
function view(string $path, array $attributes = []): void
{
    // extract() turns ['heading' => 'Home'] into a local $heading variable inside the view.
    extract($attributes);

    require base_path('views/' . $path);
}

/**
 * Send an HTTP Location header to redirect the browser, then stop script execution.
 */
function redirect(string $path): never
{
    header("Location: {$path}");
    exit();
}

/**
 * Retrieve previously submitted form input flashed to the session after validation failure.
 */
function old(string $key, mixed $default = ''): mixed
{
    $oldInput = Session::get('old', []);

    return $oldInput[$key] ?? $default;
}

/**
 * Return the currently signed-in user array from $_SESSION, or null if guest.
 */
function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;

    return is_array($user) ? $user : null;
}

/**
 * Return the signed-in user's integer ID, or null if not logged in.
 */
function current_user_id(): ?int
{
    $user = current_user();

    return isset($user['id']) ? (int) $user['id'] : null;
}

/**
 * Get (or lazily create) a random per-session CSRF token.
 * CSRF tokens prove a POST/PATCH/DELETE form came from our own site, not an external attacker.
 */
function csrf_token(): string
{
    if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        // Generate 32 cryptographically secure random bytes and encode as 64 hex characters.
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/**
 * Return a ready-to-print hidden HTML input carrying the CSRF token for forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Verify that the submitted _csrf form field matches the token stored in the user's session.
 */
function verify_csrf(): void
{
    $submitted = $_POST['_csrf'] ?? '';
    $expected = $_SESSION['_csrf'] ?? '';

    // hash_equals() compares strings in constant time to avoid timing side-channel leaks.
    if (!is_string($submitted) || !is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
        abort(Response::FORBIDDEN);
    }
}

/**
 * Translate a database status key (e.g. "want_to_read") into a readable label.
 */
function status_label(string $status): string
{
    // match() is PHP 8's strict, expression-based alternative to switch().
    return match ($status) {
        'reading' => 'Reading',
        'finished' => 'Finished',
        default => 'Want to Read',
    };
}

/**
 * Map a reading status key to its pastel CSS badge class.
 */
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

    // Clamp the rating between 1 and 5 so invalid numbers can never break the loop.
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
 * Load key=value pairs from a local .env file without overriding real system env vars.
 * Allows local overrides while letting Railway/Render/Fly environment settings take priority.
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

        // Skip blank lines, "# comment" lines, and malformed lines missing "=".
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }

        // Split on the first "=" only, in case a password itself contains "=".
        [$name, $value] = explode('=', $trimmed, 2);
        $name = trim($name);
        $value = trim($value);

        // Do not overwrite environment variables already provided by the OS or PaaS host.
        if ($name === '' || getenv($name) !== false) {
            continue;
        }

        // Strip matching surrounding single or double quotes if present.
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
