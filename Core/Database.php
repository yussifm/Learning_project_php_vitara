<?php

/*
|--------------------------------------------------------------------------
| PDO Database Wrapper (Core/Database.php)
|--------------------------------------------------------------------------
| Wraps PHP's built-in PDO extension in a small, expressive class supporting
| both SQLite (local/zero-config) and MySQL (cloud production), with strict
| prepared statements to prevent SQL injection.
*/

declare(strict_types=1);

namespace Core;

use PDO;
use PDOStatement;

class Database
{
    // Holds the active PDO connection to SQLite or MySQL.
    public PDO $connection;

    // Holds the most recently prepared/executed PDOStatement so get()/find() can read rows.
    protected ?PDOStatement $statement = null;

    public function __construct(array $config, string $username = 'root', string $password = '')
    {
        $driver = strtolower((string) ($config['driver'] ?? 'sqlite'));

        // Configure PDO best practices:
        // - FETCH_ASSOC: return associative arrays (['title' => '...']) instead of duplicate numeric keys.
        // - ERRMODE_EXCEPTION: throw exceptions on SQL errors instead of failing silently.
        // - EMULATE_PREPARES = false: force the database engine to prepare SQL and parameters separately (SQLi defense).
        $options = [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($driver === 'mysql') {
            $mysql = $config['mysql'] ?? $config;

            // Enable TLS/SSL when connecting to cloud MySQL providers (such as TiDB Cloud Starter).
            if (!empty($mysql['ssl']) || !empty($mysql['ssl_ca'])) {
                $caPath = (string) ($mysql['ssl_ca'] ?? '');
                if ($caPath === '') {
                    foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/ssl/cert.pem'] as $defaultCa) {
                        if (is_file($defaultCa)) {
                            $caPath = $defaultCa;
                            break;
                        }
                    }
                }

                if ($caPath !== '') {
                    // Use Pdo\Mysql::ATTR_SSL_CA on PHP 8.4+ to avoid deprecation notices, with fallback for 8.3.
                    $sslCaAttr = class_exists(\Pdo\Mysql::class)
                        ? \Pdo\Mysql::ATTR_SSL_CA
                        : PDO::MYSQL_ATTR_SSL_CA;
                    $options[$sslCaAttr] = $caPath;
                }
            }

            // Build the MySQL DSN (Data Source Name) connection string.
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $mysql['host'] ?? '127.0.0.1',
                $mysql['port'] ?? '3306',
                $mysql['dbname'] ?? 'shelfmark',
                $mysql['charset'] ?? 'utf8mb4'
            );

            $this->connection = new PDO(
                $dsn,
                (string) ($mysql['username'] ?? $username),
                (string) ($mysql['password'] ?? $password),
                $options
            );

            return;
        }

        // SQLite branch: ensure the parent folder (e.g. storage/) exists before creating the .sqlite file.
        $sqlitePath = (string) ($config['sqlite']['path'] ?? $config['path'] ?? ':memory:');
        if ($sqlitePath !== ':memory:') {
            $directory = dirname($sqlitePath);
            if (!is_dir($directory)) {
                mkdir($directory, 0775, true);
            }
        }

        $this->connection = new PDO('sqlite:' . $sqlitePath, null, null, $options);

        // SQLite disables foreign key cascades by default per connection; turn them on explicitly.
        $this->connection->exec('PRAGMA foreign_keys = ON;');
    }

    /**
     * Prepare and execute a parameterized SQL query, returning $this for method chaining
     * (for example: $db->query('SELECT ...', ['id' => 1])->findOrFail()).
     */
    public function query(string $sql, array $params = []): self
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);

        return $this;
    }

    /**
     * Fetch all matching rows as a list of associative arrays.
     */
    public function get(): array
    {
        // Nullsafe operator (?->) returns null if $this->statement is null; ?? [] converts that to [].
        return $this->statement?->fetchAll() ?? [];
    }

    /**
     * Fetch a single matching row, or false if no row matched.
     */
    public function find(): array|false
    {
        return $this->statement?->fetch() ?? false;
    }

    /**
     * Fetch a single row or automatically abort with HTTP 404 Not Found if missing.
     */
    public function findOrFail(): array
    {
        $result = $this->find();

        if ($result === false) {
            abort(Response::NOT_FOUND);
        }

        return $result;
    }

    /**
     * Return the auto-increment ID generated by the most recent INSERT statement.
     */
    public function lastInsertId(): string
    {
        return $this->connection->lastInsertId();
    }

    /**
     * Execute raw DDL SQL statements (such as CREATE TABLE IF NOT EXISTS during setup).
     */
    public function execRaw(string $sql): void
    {
        $this->connection->exec($sql);
    }
}
