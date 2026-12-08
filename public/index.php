<?php

/*
|--------------------------------------------------------------------------
| Front Controller (public/index.php)
|--------------------------------------------------------------------------
| Every HTTP request to Shelfmark enters through this single file.
| Keeping this inside public/ ensures visitors cannot directly browse
| Core/, Http/, storage/, or config.php from the URL bar.
*/

// Enforce strict parameter and return types in this file (catches type bugs early).
declare(strict_types=1);

// Import classes from the Core namespace so we can write Router instead of \Core\Router.
use Core\Router;
use Core\Session;
use Core\ValidationException;

// Define a constant pointing to the project root (one folder above public/).
const BASE_PATH = __DIR__ . '/../';

// Load Composer's PSR-4 autoloader so PHP automatically loads Core\ and Http\ classes on demand.
require BASE_PATH . 'vendor/autoload.php';

// Load global helper functions like e(), view(), redirect(), and csrf_field().
require BASE_PATH . 'Core/functions.php';

// Start the PHP session only if one is not already active.
if (session_status() === PHP_SESSION_NONE) {
    // Configure session cookie security flags before calling session_start().
    session_set_cookie_params([
        'lifetime' => 0,      // Cookie expires when the browser closes.
        'path' => '/',        // Valid across the entire site.
        'httponly' => true,   // Blocks JavaScript (document.cookie) from reading the session ID (XSS defense).
        'samesite' => 'Lax',  // Helps prevent cross-site request forgery on external links/forms.
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'), // Send over HTTPS only when TLS is active.
    ]);

    // Resume an existing session or create a fresh one for this visitor.
    session_start();
}

// Register shared services (like the PDO Database connection) into the Service Container.
require BASE_PATH . 'bootstrap.php';

// Create the custom router and load our application's URL-to-controller map.
$router = new Router();
require BASE_PATH . 'routes.php';

// Extract just the URL path (e.g., "/books" from "/books?status=reading").
// The ?: '/' fallback ensures an empty path still resolves to the homepage "/".
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Support HTTP method spoofing: HTML forms only send GET or POST, so edit/delete
// forms include a hidden <input name="_method" value="PATCH|DELETE"> field.
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    // Match the URI + HTTP method, verify CSRF + middleware, and run the controller.
    $router->route($uri, (string) $method);
} catch (ValidationException $exception) {
    // PRG (Post-Redirect-Get) pattern: if a form fails validation, save the errors
    // and safe "old" input into temporary flash session data, then redirect back.
    Session::flash('errors', $exception->errors);
    Session::flash('old', $exception->old);

    redirect($router->previousUrl());
}

// Clear one-time flash data at the end of a normal GET request so old errors/banners
// disappear if the user refreshes the page.
Session::unflash();
