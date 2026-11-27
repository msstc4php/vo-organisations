<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The two leading check digits of an Australian Business Number: with the first digit reduced by 1 and the weights
 * `10 1 3 5 7 9 11 13 15 17 19`, the sum is divisible by 89; a first digit 0 has no reduced digit and is never valid.
 *
 * @see docs/sources/ORGANISATIONS.md "AU ABN"
 *
 * @internal
 */
final class AbnCheckDigits
{
    private const array WEIGHTS = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];

    private const array BODY_WEIGHTS = [3, 5, 7, 9, 11, 13, 15, 17, 19];

    private function __construct()
    {
    }

    /**
     * @param string $body the nine digits that follow the check digits
     *
     * @return non-empty-string two digits
     *
     * @throws LogicException when `$body` is not nine digits
     */
    public static function compute(string $body): string
    {
        if (\preg_match('/\A[0-9]{9}\z/', $body) !== 1) {
            throw new LogicException('Malformed ABN body.');
        }

        $sum = WeightedSum::of($body, self::BODY_WEIGHTS);

        return (string) (10 + (89 - $sum % 89) % 89);
    }

    public static function isValid(string $value): bool
    {
        if (\preg_match('/\A[1-9][0-9]{10}\z/', $value) !== 1) {
            return false;
        }

        return 0 === (WeightedSum::of($value, self::WEIGHTS) - 10 + 89) % 89;
    }
}
