<?php

declare(strict_types=1);

$env = static function (string $key, string $default = ''): string {
    $value = getenv($key);

    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
};

$mysqlHost = $env('MYSQLHOST', $env('DB_HOST', '127.0.0.1'));
$hasRailwayMysql = $env('MYSQLHOST') !== '';
$connection = strtolower($env('DB_CONNECTION', $hasRailwayMysql ? 'mysql' : 'sqlite'));

$sqlitePath = $env('DB_SQLITE_PATH', base_path('storage/database.sqlite'));
if ($sqlitePath !== ':memory:' && !str_starts_with($sqlitePath, '/')) {
    $sqlitePath = base_path($sqlitePath);
}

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
            'charset' => 'utf8mb4',
        ],
    ],
];
