<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The two Dutch checks, in the order the BMF text orders them: modulo 11 first (weights 9..2 over C1..C8, the result
 * equals C9, a result of 10 is invalid), and only when that fails modulo 97 over `NL` plus the twelve-character body
 * with every letter replaced by two digits (A = 10 ... Z = 35, `+` = 36, `*` = 37), which must leave 1. The modulo 11
 * group is the text's format (nine digits, `B`, two digits); any other body is judged by modulo 97 only. The suffix
 * `>00` and the control pair `02`-`98` are not enforced.
 *
 * @see docs/sources/ORGANISATIONS.md "BMF UID construction rules", NL (BMF pp. 14-17)
 *
 * @internal
 */
final class DutchVatCheckDigit
{
    private const array SYMBOL_DIGITS = ['+' => '36', '*' => '37'];

    private function __construct()
    {
    }

    public static function isValid(string $body): bool
    {
        return self::modulo11($body) || self::modulo97($body);
    }

    private static function modulo11(string $body): bool
    {
        if (\preg_match('/\A[0-9]{9}B[0-9]{2}\z/', $body) !== 1) {
            return false;
        }

        $remainder = WeightedSum::of(\substr($body, 0, 8), [9, 8, 7, 6, 5, 4, 3, 2]) % 11;

        return $remainder !== 10 && (string) $remainder === $body[8];
    }

    private static function modulo97(string $body): bool
    {
        if (\preg_match('/\A[0-9A-Z+*]{12}\z/', $body) !== 1) {
            return false;
        }

        $digits = '';
        foreach (\str_split('NL' . $body) as $char) {
            $digits .= self::SYMBOL_DIGITS[$char]
                ?? (\ctype_alpha($char) ? (string) (\ord($char) - 55) : $char);
        }

        return Remainder::of($digits, 97) === 1;
    }
}
