<?php

/*
|--------------------------------------------------------------------------
| Book Form Validation Object (Http/Forms/BookForm.php)
|--------------------------------------------------------------------------
| Validates both creating and updating a book entry, and provides sanitized()
| to convert blank optional inputs into clean database NULL values.
*/

declare(strict_types=1);

namespace Http\Forms;

use Core\ValidationException;
use Core\Validator;

class BookForm
{
    /**
     * Allowed reading status values stored in the books.status column.
     *
     * @var array<int, string>
     */
    public const array STATUSES = ['want_to_read', 'reading', 'finished'];

    /** @var array<string, string> */
    protected array $errors = [];

    /**
     * @param array<string, mixed> $attributes
     */
    public function __construct(public readonly array $attributes)
    {
        if (!Validator::string($attributes['title'] ?? '', 1, 180)) {
            $this->errors['title'] = 'A book title between 1 and 180 characters is required.';
        }

        if (!Validator::string($attributes['author'] ?? '', 1, 120)) {
            $this->errors['author'] = 'An author name between 1 and 120 characters is required.';
        }

        if (!Validator::inList($attributes['status'] ?? '', self::STATUSES)) {
            $this->errors['status'] = 'Please select a valid reading status.';
        }

        if (!Validator::optionalIntBetween($attributes['published_year'] ?? null, 1450, 2100)) {
            $this->errors['published_year'] = 'Published year must be between 1450 and 2100.';
        }

        if (!Validator::optionalIntBetween($attributes['rating'] ?? null, 1, 5)) {
            $this->errors['rating'] = 'Rating must be a whole number from 1 to 5.';
        }

        // Notes are optional, so only enforce the 2,000-char max length when non-empty.
        $notes = $attributes['notes'] ?? '';
        if (is_string($notes) && trim($notes) !== '' && !Validator::string($notes, 1, 2000)) {
            $this->errors['notes'] = 'Notes cannot exceed 2,000 characters.';
        }
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public static function validate(array $attributes): static
    {
        $instance = new static($attributes);

        return $instance->failed() ? $instance->throw() : $instance;
    }

    public function throw(): never
    {
        ValidationException::throw(
            $this->errors(),
            [
                'title' => (string) ($this->attributes['title'] ?? ''),
                'author' => (string) ($this->attributes['author'] ?? ''),
                'published_year' => (string) ($this->attributes['published_year'] ?? ''),
                'status' => (string) ($this->attributes['status'] ?? 'want_to_read'),
                'rating' => (string) ($this->attributes['rating'] ?? ''),
                'notes' => (string) ($this->attributes['notes'] ?? ''),
            ]
        );
    }

    public function failed(): bool
    {
        return count($this->errors) > 0;
    }

    /**
     * @return array<string, string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Normalize validated form strings into clean types for PDO INSERT/UPDATE queries.
     *
     * @return array{title: string, author: string, published_year: ?int, status: string, rating: ?int, notes: ?string}
     */
    public function sanitized(): array
    {
        $yearRaw = trim((string) ($this->attributes['published_year'] ?? ''));
        $ratingRaw = trim((string) ($this->attributes['rating'] ?? ''));
        $notesRaw = trim((string) ($this->attributes['notes'] ?? ''));

        return [
            'title' => trim((string) $this->attributes['title']),
            'author' => trim((string) $this->attributes['author']),
            'published_year' => $yearRaw === '' ? null : (int) $yearRaw,
            'status' => (string) $this->attributes['status'],
            'rating' => $ratingRaw === '' ? null : (int) $ratingRaw,
            'notes' => $notesRaw === '' ? null : $notesRaw,
        ];
    }
}
