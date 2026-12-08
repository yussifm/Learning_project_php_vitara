<?php

/*
|--------------------------------------------------------------------------
| Reusable Input Validator (Core/Validator.php)
|--------------------------------------------------------------------------
| Pure static helper methods for checking strings, emails, allowed lists,
| and optional integer ranges. Pure functions like these are easy to unit test.
*/

declare(strict_types=1);

namespace Core;

class Validator
{
    /**
     * Check that $value is a string whose trimmed length falls within [$min, $max].
     */
    public static function string(mixed $value, int $min = 1, int $max = 255): bool
    {
        if (!is_string($value)) {
            return false;
        }

        // Trim leading/trailing spaces so "   " does not count as a valid title.
        $trimmed = trim($value);
        $length = strlen($trimmed);

        return $length >= $min && $length <= $max;
    }

    /**
     * Check that $value is a syntactically valid email address.
     */
    public static function email(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        return filter_var(trim($value), FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Check that $value strictly matches one of the allowed string options.
     *
     * @param array<int, string> $allowed
     */
    public static function inList(mixed $value, array $allowed): bool
    {
        // Third argument "true" enforces strict type comparison (===).
        return is_string($value) && in_array($value, $allowed, true);
    }

    /**
     * Validate an optional numeric field (like published_year or rating).
     * Empty/null passes; otherwise it must be an integer between $min and $max.
     */
    public static function optionalIntBetween(mixed $value, int $min, int $max): bool
    {
        // Allow optional fields to be left blank in HTML forms.
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return true;
        }

        // Reject booleans, arrays, and decimals explicitly before filter_var().
        if (is_bool($value) || is_array($value) || is_float($value)) {
            return false;
        }

        // FILTER_VALIDATE_INT converts "2021" to 2021 or returns false for "abc" / "4.5".
        $filtered = filter_var($value, FILTER_VALIDATE_INT);
        if ($filtered === false) {
            return false;
        }

        return $filtered >= $min && $filtered <= $max;
    }
}
