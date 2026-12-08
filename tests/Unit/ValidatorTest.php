<?php

/*
|--------------------------------------------------------------------------
| Validator Unit Tests (tests/Unit/ValidatorTest.php)
|--------------------------------------------------------------------------
| Uses Pest's readable it(..., fn) and expect(...)->toBeTrue()/toBeFalse()
| assertions to verify every edge case in Core\Validator.
*/

declare(strict_types=1);

use Core\Validator;

it('validates string lengths after trimming whitespace', function () {
    // Normal non-empty title passes default (1..255) bounds.
    expect(Validator::string('Project Hail Mary'))->toBeTrue();

    // Whitespace-only input must fail even though it has 3 characters before trim().
    expect(Validator::string('   '))->toBeFalse();

    // Custom min/max boundaries (3..10).
    expect(Validator::string('ab', 3, 10))->toBeFalse();
    expect(Validator::string('abc', 3, 10))->toBeTrue();
    expect(Validator::string('abcdefghijk', 3, 10))->toBeFalse();

    // Non-string types (null) fail cleanly without throwing a TypeError.
    expect(Validator::string(null))->toBeFalse();
});

it('validates email addresses', function () {
    expect(Validator::email('maya@readingroom.app'))->toBeTrue();
    // Leading/trailing whitespace is trimmed before FILTER_VALIDATE_EMAIL runs.
    expect(Validator::email('  maya@readingroom.app  '))->toBeTrue();
    expect(Validator::email('not-an-email'))->toBeFalse();
    expect(Validator::email(''))->toBeFalse();
    expect(Validator::email(123))->toBeFalse();
});

it('validates allowed status list values strictly', function () {
    $allowed = ['want_to_read', 'reading', 'finished'];

    expect(Validator::inList('reading', $allowed))->toBeTrue();
    expect(Validator::inList('finished', $allowed))->toBeTrue();
    expect(Validator::inList('abandoned', $allowed))->toBeFalse();
    expect(Validator::inList(null, $allowed))->toBeFalse();
});

it('validates optional integer ranges cleanly', function () {
    // Blank strings and null are valid because rating and published_year are optional.
    expect(Validator::optionalIntBetween('', 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween(null, 1, 5))->toBeTrue();

    // Valid ratings (1..5) and out-of-range / non-numeric inputs.
    expect(Validator::optionalIntBetween('5', 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween(1, 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween('0', 1, 5))->toBeFalse();
    expect(Validator::optionalIntBetween('6', 1, 5))->toBeFalse();
    expect(Validator::optionalIntBetween('abc', 1, 5))->toBeFalse();

    // Valid published years (1450..2100).
    expect(Validator::optionalIntBetween('2021', 1450, 2100))->toBeTrue();
    expect(Validator::optionalIntBetween('1200', 1450, 2100))->toBeFalse();
});
