<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The check letter of an Irish VAT number, modulo 23 with the table 0 = W, 1 = A ... 22 = V. Old style (C2 a letter,
 * `+` or `*`): the digits taken in the order 0 C3 C4 C5 C6 C7 C1, weights 8..2. New style, eight characters: seven
 * digits, weights 8..2. New style, nine characters: as eight plus the ninth letter (A = 1 ... I = 9) times 9. A shape
 * none of the three versions covers (nine characters with a letter at C2, or with C9 outside A-I) reports null, because
 * the text publishes no check for it. The letter ranges (C8 A-W) are not enforced: a computed letter that differs
 * from C8 reports false.
 *
 * @see docs/sources/ORGANISATIONS.md "BMF UID construction rules", IE (BMF pp. 10-11)
 *
 * @internal
 */
final class IrishVatCheckDigit
{
    private const string LETTERS = 'WABCDEFGHIJKLMNOPQRSTUV';

    private function __construct()
    {
    }

    public static function report(string $body): ?bool
    {
        if (\preg_match('/\A[0-9][A-Z+*][0-9]{5}[A-Z]\z/', $body) === 1) {
            $digits = '0' . \substr($body, 2, 5) . $body[0];

            return self::letter($digits, 0) === $body[7];
        }

        if (\preg_match('/\A[0-9]{7}[A-Z]\z/', $body) === 1) {
            return self::letter(\substr($body, 0, 7), 0) === $body[7];
        }

        if (\preg_match('/\A[0-9]{7}[A-Z][A-I]\z/', $body) === 1) {
            return self::letter(\substr($body, 0, 7), \max(0, (\ord($body[8]) - 64) * 9)) === $body[7];
        }

        return null;
    }

    /**
     * @param string $digits seven digits, weights 8..2
     * @param non-negative-int $extra added to the weighted sum before the reduction
     *
     * @return non-empty-string
     */
    private static function letter(string $digits, int $extra): string
    {
        return self::LETTERS[(WeightedSum::of($digits, [8, 7, 6, 5, 4, 3, 2]) + $extra) % 23];
    }
}
