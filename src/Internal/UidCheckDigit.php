<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The check digit of a Swiss UID: weights `5 4 3 2 7 6 5 4`, modulus 11, 11 − remainder, remainder 0 giving 0; a result
 * of 10 is never issued.
 *
 * @see docs/sources/ORGANISATIONS.md "CH UID"
 *
 * @internal
 */
final class UidCheckDigit
{
    private const array WEIGHTS = [5, 4, 3, 2, 7, 6, 5, 4];

    private function __construct()
    {
    }

    /**
     * @param string $body the eight digits after `CHE`
     *
     * @return non-empty-string|null one digit; null when the result is 10 (never issued)
     *
     * @throws LogicException when `$body` is not eight digits
     */
    public static function compute(string $body): ?string
    {
        if (\preg_match('/\A[0-9]{8}\z/', $body) !== 1) {
            throw new LogicException('Malformed UID body.');
        }

        $remainder = WeightedSum::of($body, self::WEIGHTS) % 11;
        if ($remainder === 0) {
            return '0';
        }

        return $remainder === 1 ? null : (string) (11 - $remainder);
    }

    public static function isValid(string $value): bool
    {
        return \preg_match('/\A[0-9]{9}\z/', $value) === 1
            && self::compute(\substr($value, 0, 8)) === $value[8];
    }
}
