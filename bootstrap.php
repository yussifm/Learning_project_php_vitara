<?php

declare(strict_types=1);

use Core\App;
use Core\Container;
use Core\Database;
use Core\DatabaseSeeder;

load_env(base_path('.env'));

$container = new Container();

$container->bind(Database::class, function (): Database {
    static $instance = null;

    if ($instance instanceof Database) {
        return $instance;
    }

    $config = require base_path('config.php');
    $dbConfig = $config['database'];
    $driver = (string) ($dbConfig['driver'] ?? 'sqlite');

    $instance = new Database(
        $dbConfig,
        (string) ($dbConfig['mysql']['username'] ?? 'root'),
        (string) ($dbConfig['mysql']['password'] ?? '')
    );

    DatabaseSeeder::ensureReady($instance, $driver);

    return $instance;
});

App::setContainer($container);
