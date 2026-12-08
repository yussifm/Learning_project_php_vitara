<?php

declare(strict_types=1);

namespace Core;

use PDO;
use PDOStatement;

class Database
{
    public PDO $connection;
    protected ?PDOStatement $statement = null;

    public function __construct(array $config, string $username = 'root', string $password = '')
    {
        $driver = strtolower((string) ($config['driver'] ?? 'sqlite'));

        $options = [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($driver === 'mysql') {
            $mysql = $config['mysql'] ?? $config;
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

        $sqlitePath = (string) ($config['sqlite']['path'] ?? $config['path'] ?? ':memory:');
        if ($sqlitePath !== ':memory:') {
            $directory = dirname($sqlitePath);
            if (!is_dir($directory)) {
                mkdir($directory, 0775, true);
            }
        }

        $this->connection = new PDO('sqlite:' . $sqlitePath, null, null, $options);
        $this->connection->exec('PRAGMA foreign_keys = ON;');
    }

    public function query(string $sql, array $params = []): self
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);

        return $this;
    }

    public function get(): array
    {
        return $this->statement?->fetchAll() ?? [];
    }

    public function find(): array|false
    {
        return $this->statement?->fetch() ?? false;
    }

    public function findOrFail(): array
    {
        $result = $this->find();

        if ($result === false) {
            abort(Response::NOT_FOUND);
        }

        return $result;
    }

    public function lastInsertId(): string
    {
        return $this->connection->lastInsertId();
    }

    public function execRaw(string $sql): void
    {
        $this->connection->exec($sql);
    }
}
