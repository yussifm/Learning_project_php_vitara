<?php

/*
|--------------------------------------------------------------------------
| Validation Exception (Core/ValidationException.php)
|--------------------------------------------------------------------------
| Thrown by Form objects when user input fails validation. Caught centrally
| in public/index.php to flash errors + safe old values and redirect back.
*/

declare(strict_types=1);

namespace Core;

use Exception;

class ValidationException extends Exception
{
    /**
     * PHP 8 constructor property promotion automatically declares and assigns
     * public readonly $errors and $old properties.
     *
     * @param array<string, string> $errors
     * @param array<string, mixed> $old
     */
    public function __construct(
        public readonly array $errors,
        public readonly array $old
    ) {
        parent::__construct('The given data failed validation.');
    }

    /**
     * Named static constructor for throwing cleanly: ValidationException::throw(...).
     *
     * @param array<string, string> $errors
     * @param array<string, mixed> $old
     */
    public static function throw(array $errors, array $old): never
    {
        throw new static($errors, $old);
    }
}
