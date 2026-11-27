<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The two check digits of a CNPJ, numeric or alphanumeric: weights over ASCII − 48, modulus 11, a remainder of 0 or 1
 * giving 0, otherwise 11 − remainder.
 *
 * @see docs/sources/ORGANISATIONS.md "BR CNPJ"
 *
 * @internal
 */
final class CnpjCheckDigits
{
    private const array FIRST_WEIGHTS = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    private const array SECOND_WEIGHTS = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    private function __construct()
    {
    }

    /**
     * @param string $body the first twelve characters, digits or upper-case letters
     *
     * @return non-empty-string two digits
     *
     * @throws LogicException when `$body` is not twelve characters of 0-9 and A-Z
     */
    public static function compute(string $body): string
    {
        if (\preg_match('/\A[0-9A-Z]{12}\z/', $body) !== 1) {
            throw new LogicException('Malformed CNPJ body.');
        }

        $first = self::digit(WeightedSum::of($body, self::FIRST_WEIGHTS));
        $second = self::digit(WeightedSum::of($body . $first, self::SECOND_WEIGHTS));

        return $first . $second;
    }

    public static function isValid(string $value): bool
    {
        return \preg_match('/\A[0-9A-Z]{12}[0-9]{2}\z/', $value) === 1
            && self::compute(\substr($value, 0, 12)) === \substr($value, 12);
    }

    /**
     * @param non-negative-int $sum
     *
     * @return non-empty-string
     */
    private static function digit(int $sum): string
    {
        $remainder = $sum % 11;

        return (string) ($remainder < 2 ? 0 : 11 - $remainder);
    }
}
