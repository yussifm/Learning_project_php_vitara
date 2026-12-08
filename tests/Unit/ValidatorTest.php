<?php

declare(strict_types=1);

use Core\Validator;

it('validates string lengths after trimming whitespace', function () {
    expect(Validator::string('Project Hail Mary'))->toBeTrue();
    expect(Validator::string('   '))->toBeFalse();
    expect(Validator::string('ab', 3, 10))->toBeFalse();
    expect(Validator::string('abc', 3, 10))->toBeTrue();
    expect(Validator::string('abcdefghijk', 3, 10))->toBeFalse();
    expect(Validator::string(null))->toBeFalse();
});

it('validates email addresses', function () {
    expect(Validator::email('maya@readingroom.app'))->toBeTrue();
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
    expect(Validator::optionalIntBetween('', 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween(null, 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween('5', 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween(1, 1, 5))->toBeTrue();
    expect(Validator::optionalIntBetween('0', 1, 5))->toBeFalse();
    expect(Validator::optionalIntBetween('6', 1, 5))->toBeFalse();
    expect(Validator::optionalIntBetween('abc', 1, 5))->toBeFalse();
    expect(Validator::optionalIntBetween('2021', 1450, 2100))->toBeTrue();
    expect(Validator::optionalIntBetween('1200', 1450, 2100))->toBeFalse();
});
