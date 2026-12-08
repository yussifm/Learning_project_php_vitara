<?php

declare(strict_types=1);

namespace Http\Forms;

use Core\ValidationException;
use Core\Validator;

class RegistrationForm
{
    /** @var array<string, string> */
    protected array $errors = [];

    /**
     * @param array<string, mixed> $attributes
     */
    public function __construct(public readonly array $attributes)
    {
        if (!Validator::string($attributes['name'] ?? '', 2, 120)) {
            $this->errors['name'] = 'Please provide a name between 2 and 120 characters.';
        }

        if (!Validator::email($attributes['email'] ?? '')) {
            $this->errors['email'] = 'Please provide a valid email address.';
        }

        if (!Validator::string($attributes['password'] ?? '', 8, 255)) {
            $this->errors['password'] = 'Please choose a password of at least 8 characters.';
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
                'name' => (string) ($this->attributes['name'] ?? ''),
                'email' => (string) ($this->attributes['email'] ?? ''),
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

    public function error(string $field, string $message): static
    {
        $this->errors[$field] = $message;

        return $this;
    }
}
