<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The tenth digit of a Polish tax number: weights 6 5 7 2 3 4 5 6 7 over the first nine digits, modulo 11, a remainder
 * of 10 meaning the number is invalid. The source is the Austrian BMF's publication of the Polish rule.
 *
 * @see docs/sources/ORGANISATIONS.md "BMF UID construction rules", PL (BMF p. 27)
 *
 * @internal
 */
final class PolishTaxNumberCheckDigit
{
    private function __construct()
    {
    }

    public static function isValid(string $value): bool
    {
        if (\preg_match('/\A[0-9]{10}\z/', $value) !== 1) {
            return false;
        }

        $remainder = WeightedSum::of(\substr($value, 0, 9), [6, 5, 7, 2, 3, 4, 5, 6, 7]) % 11;

        return $remainder !== 10 && (string) $remainder === $value[9];
    }
}
