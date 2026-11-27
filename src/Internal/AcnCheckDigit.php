<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The last digit of an Australian Company Number (also ARBN and ARSN): weights 8..1 over the first eight digits, the
 * sum modulo 10, complemented to 10, 10 becoming 0.
 *
 * @see docs/sources/ORGANISATIONS.md "AU ACN"
 *
 * @internal
 */
final class AcnCheckDigit
{
    private const array WEIGHTS = [8, 7, 6, 5, 4, 3, 2, 1];

    private function __construct()
    {
    }

    /**
     * @param string $body the first eight digits
     *
     * @return non-empty-string one digit
     *
     * @throws LogicException when `$body` is not eight digits
     */
    public static function compute(string $body): string
    {
        if (\preg_match('/\A[0-9]{8}\z/', $body) !== 1) {
            throw new LogicException('Malformed ACN body.');
        }

        return (string) ((10 - WeightedSum::of($body, self::WEIGHTS) % 10) % 10);
    }

    public static function isValid(string $value): bool
    {
        return \preg_match('/\A[0-9]{9}\z/', $value) === 1
            && self::compute(\substr($value, 0, 8)) === $value[8];
    }
}
