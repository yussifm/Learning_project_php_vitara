<?php

/*
|--------------------------------------------------------------------------
| Application Bootstrap (bootstrap.php)
|--------------------------------------------------------------------------
| Wires shared services into our Dependency Injection / Service Container
| so controllers can ask for Core\Database without rebuilding PDO each time.
*/

declare(strict_types=1);

use Core\App;
use Core\Container;
use Core\Database;
use Core\DatabaseSeeder;

// Read local .env variables (if a .env file exists) before reading config.php.
load_env(base_path('.env'));

// Create a fresh service container instance.
$container = new Container();

// Register a recipe (closure) explaining how to build Core\Database when requested.
$container->bind(Database::class, function (): Database {
    // A static local variable keeps the connection alive for the rest of this request
    // so multiple queries reuse the same PDO instance instead of reconnecting.
    static $instance = null;

    if ($instance instanceof Database) {
        return $instance;
    }

    // Load the database configuration array from config.php.
    $config = require base_path('config.php');
    $dbConfig = $config['database'];
    $driver = (string) ($dbConfig['driver'] ?? 'sqlite');

    // Instantiate our Database wrapper (which opens the PDO connection).
    $instance = new Database(
        $dbConfig,
        (string) ($dbConfig['mysql']['username'] ?? 'root'),
        (string) ($dbConfig['mysql']['password'] ?? '')
    );

    // Automatically create tables if missing and insert demo data on first launch.
    DatabaseSeeder::ensureReady($instance, $driver);

    return $instance;
});

// Store the container globally on Core\App so any controller can call App::resolve().
App::setContainer($container);
