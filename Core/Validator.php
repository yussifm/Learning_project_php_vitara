<?php

declare(strict_types=1);

namespace Core;

class Validator
{
    public static function string(mixed $value, int $min = 1, int $max = 255): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $trimmed = trim($value);
        $length = strlen($trimmed);

        return $length >= $min && $length <= $max;
    }

    public static function email(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        return filter_var(trim($value), FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * @param array<int, string> $allowed
     */
    public static function inList(mixed $value, array $allowed): bool
    {
        return is_string($value) && in_array($value, $allowed, true);
    }

    public static function optionalIntBetween(mixed $value, int $min, int $max): bool
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return true;
        }

        if (is_bool($value) || is_array($value) || is_float($value)) {
            return false;
        }

        $filtered = filter_var($value, FILTER_VALIDATE_INT);
        if ($filtered === false) {
            return false;
        }

        return $filtered >= $min && $filtered <= $max;
    }
}
