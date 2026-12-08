-- SQLite Schema for Shelfmark (database/schema.sqlite.sql)
-- Used automatically in local development or on single-disk cloud deploys.

-- Users table: stores registered accounts and Bcrypt password hashes.
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,              -- Unique auto-incrementing user ID.
    name VARCHAR(120) NOT NULL,                        -- Display name shown in the top bar.
    email VARCHAR(255) NOT NULL UNIQUE,                -- UNIQUE prevents duplicate accounts per email.
    password VARCHAR(255) NOT NULL,                    -- Stores password_hash() Bcrypt output (never plain text).
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Books table: each row belongs to one user via user_id.
CREATE TABLE IF NOT EXISTS books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,                          -- Links this book to users.id.
    title VARCHAR(180) NOT NULL,
    author VARCHAR(120) NOT NULL,
    published_year INTEGER NULL,                       -- Optional 4-digit publication year.
    status VARCHAR(20) NOT NULL DEFAULT 'want_to_read', -- 'want_to_read', 'reading', or 'finished'.
    rating INTEGER NULL,                               -- Optional 1-5 rating.
    notes TEXT NULL,                                   -- Optional personal reading takeaways.
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- Foreign key ensures a book cannot reference a non-existent user;
    -- ON DELETE CASCADE automatically removes a user's books if their account is deleted.
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- Indexes speed up filtering by owner (WHERE user_id = ?) and status tabs (WHERE status = ?).
CREATE INDEX IF NOT EXISTS idx_books_user_id ON books (user_id);
CREATE INDEX IF NOT EXISTS idx_books_status ON books (status);
