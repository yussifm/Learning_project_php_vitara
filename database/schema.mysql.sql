-- MySQL Schema for Shelfmark (database/schema.mysql.sql)
-- Used automatically when DB_CONNECTION=mysql or Railway MYSQLHOST vars are set.

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,        -- Positive integer primary key.
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,                -- Unique index rejects duplicate emails at DB level.
    password VARCHAR(255) NOT NULL,                    -- Bcrypt hash from password_hash().
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,                     -- Must match users.id type (INT UNSIGNED) for FK.
    title VARCHAR(180) NOT NULL,
    author VARCHAR(120) NOT NULL,
    published_year SMALLINT UNSIGNED NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'want_to_read',
    rating TINYINT UNSIGNED NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- MySQL auto-updates updated_at whenever any column on the row changes.
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- Foreign key + indexes for fast per-user and per-status queries.
    CONSTRAINT fk_books_user_id FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_books_user_id (user_id),
    INDEX idx_books_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
