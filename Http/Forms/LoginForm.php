<?php

declare(strict_types=1);

namespace Http\Forms;

use Core\ValidationException;
use Core\Validator;

class LoginForm
{
    /** @var array<string, string> */
    protected array $errors = [];

    /**
     * @param array<string, mixed> $attributes
     */
    public function __construct(public readonly array $attributes)
    {
        if (!Validator::email($attributes['email'] ?? '')) {
            $this->errors['email'] = 'Please enter a valid email address.';
        }

        if (!Validator::string($attributes['password'] ?? '', 1, 255)) {
            $this->errors['password'] = 'Please enter your password.';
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
            ['email' => (string) ($this->attributes['email'] ?? '')]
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
