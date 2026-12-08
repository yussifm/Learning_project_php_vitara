<?php

/*
|--------------------------------------------------------------------------
| Application Configuration (config.php)
|--------------------------------------------------------------------------
| Centralizes environment-driven settings so credentials are never hard-coded
| into Core/Database.php. Supports zero-config SQLite locally and MySQL in cloud hosts.
*/

declare(strict_types=1);

// Small helper closure to read an environment variable with a default fallback.
// Using "static" avoids binding $this since this closure does not belong to an object.
$env = static function (string $key, string $default = ''): string {
    $value = getenv($key);

    // If the env var is missing (false) or blank, return the safe default.
    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
};

// Railway sets MYSQLHOST automatically when you attach a MySQL plugin.
// Otherwise we fall back to DB_HOST or 127.0.0.1.
$mysqlHost = $env('MYSQLHOST', $env('DB_HOST', '127.0.0.1'));
$hasRailwayMysql = $env('MYSQLHOST') !== '';

// Choose the database driver: explicit DB_CONNECTION wins, otherwise mysql on Railway or sqlite locally.
$connection = strtolower($env('DB_CONNECTION', $hasRailwayMysql ? 'mysql' : 'sqlite'));

// Resolve the SQLite file path. Relative paths (like "storage/database.sqlite")
// are anchored to the project root via base_path(); absolute paths (like "/data/db.sqlite") stay as-is.
$sqlitePath = $env('DB_SQLITE_PATH', base_path('storage/database.sqlite'));
if ($sqlitePath !== ':memory:' && !str_starts_with($sqlitePath, '/')) {
    $sqlitePath = base_path($sqlitePath);
}

// Return an associative array of settings consumed by bootstrap.php.
return [
    'app' => [
        'name' => $env('APP_NAME', 'Shelfmark'),
    ],
    'database' => [
        'driver' => $connection,
        'sqlite' => [
            'path' => $sqlitePath,
        ],
        'mysql' => [
            'host' => $mysqlHost,
            'port' => $env('MYSQLPORT', $env('DB_PORT', '3306')),
            'dbname' => $env('MYSQLDATABASE', $env('DB_DATABASE', 'shelfmark')),
            'username' => $env('MYSQLUSER', $env('DB_USERNAME', 'root')),
            'password' => $env('MYSQLPASSWORD', $env('DB_PASSWORD', '')),
            'charset' => 'utf8mb4', // Full UTF-8 support for international characters.
            // Enable TLS automatically for TiDB Cloud hosts or when DB_SSL=true is configured.
            'ssl' => filter_var(
                $env('DB_SSL', str_ends_with($mysqlHost, '.tidbcloud.com') ? 'true' : 'false'),
                FILTER_VALIDATE_BOOLEAN
            ),
            'ssl_ca' => $env('DB_SSL_CA', ''),
        ],
    ],
];
