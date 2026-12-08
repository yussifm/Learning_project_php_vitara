<?php

declare(strict_types=1);

namespace Core;

use Exception;

class ValidationException extends Exception
{
    /**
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
     * @param array<string, string> $errors
     * @param array<string, mixed> $old
     */
    public static function throw(array $errors, array $old): never
    {
        throw new static($errors, $old);
    }
}
