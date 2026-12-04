<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The last digit of a Lithuanian VAT number, nine digits (legal persons) or twelve (temporarily registered): weights
 * 1 2 3 ... over all digits before it, modulo 11; a remainder of 10 repeats with weights 3 4 5 ..., and a second 10
 * gives 0. The `1` at C8 (nine digits) or C11 (twelve) is not enforced.
 *
 * @see docs/sources/ORGANISATIONS.md "BMF UID construction rules", LT (BMF p. 24)
 *
 * @internal
 */
final class LithuanianVatCheckDigit
{
    private const array FIRST_9 = [1, 2, 3, 4, 5, 6, 7, 8];

    private const array SECOND_9 = [3, 4, 5, 6, 7, 8, 9, 1];

    private const array FIRST_12 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 1, 2];

    private const array SECOND_12 = [3, 4, 5, 6, 7, 8, 9, 1, 2, 3, 4];

    private function __construct()
    {
    }

    public static function isValid(string $body): bool
    {
        if (\preg_match('/\A(?:[0-9]{9}|[0-9]{12})\z/', $body) !== 1) {
            return false;
        }

        $long = \strlen($body) === 12;
        $digits = \substr($body, 0, $long ? 11 : 8);
        $check = $body[$long ? 11 : 8];

        $first = WeightedSum::of($digits, $long ? self::FIRST_12 : self::FIRST_9) % 11;

        if ($first !== 10) {
            return (string) $first === $check;
        }

        $second = WeightedSum::of($digits, $long ? self::SECOND_12 : self::SECOND_9) % 11;

        return ($second === 10 ? '0' : (string) $second) === $check;
    }
}
