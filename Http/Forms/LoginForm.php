<?php

/*
|--------------------------------------------------------------------------
| Login Form Validation Object (Http/Forms/LoginForm.php)
|--------------------------------------------------------------------------
| Extracts login validation out of the session controller so the controller
| stays short and readable. Never flashes the password back to the session.
*/

declare(strict_types=1);

namespace Http\Forms;

use Core\ValidationException;
use Core\Validator;

class LoginForm
{
    /** @var array<string, string> */
    protected array $errors = [];

    /**
     * Validate the submitted login fields as soon as the object is constructed.
     *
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
     * Validate input and either return the form instance or throw ValidationException.
     *
     * @param array<string, mixed> $attributes
     */
    public static function validate(array $attributes): static
    {
        $instance = new static($attributes);

        return $instance->failed() ? $instance->throw() : $instance;
    }

    /**
     * Throw a ValidationException with errors and ONLY safe old input (no password).
     */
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

    /**
     * Attach an extra error message (e.g. "No matching account found") and return $this for chaining.
     */
    public function error(string $field, string $message): static
    {
        $this->errors[$field] = $message;

        return $this;
    }
}
