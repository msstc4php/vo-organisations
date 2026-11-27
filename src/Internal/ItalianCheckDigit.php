<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The control digit of the eleven-digit Italian code of a non-natural person, which is the partita IVA: odd positions
 * added, even positions doubled with a two-digit result reduced to the sum of its digits, the check being
 * `(10 − total mod 10) mod 10`.
 *
 * @see docs/sources/ORGANISATIONS.md "IT partita IVA"
 *
 * @internal
 */
final class ItalianCheckDigit
{
    private function __construct()
    {
    }

    /**
     * @param string $body the first ten digits
     *
     * @return non-empty-string one digit
     *
     * @throws LogicException when `$body` is not ten digits
     */
    public static function compute(string $body): string
    {
        if (\preg_match('/\A[0-9]{10}\z/', $body) !== 1) {
            throw new LogicException('Malformed partita IVA body.');
        }

        $total = 0;
        foreach (\str_split($body) as $index => $char) {
            $digit = (int) $char;
            $total += $index % 2 === 0 ? $digit : \intdiv($digit * 2, 10) + $digit * 2 % 10;
        }

        return (string) ((10 - $total % 10) % 10);
    }

    public static function isValid(string $value): bool
    {
        return \preg_match('/\A[0-9]{11}\z/', $value) === 1
            && self::compute(\substr($value, 0, 10)) === $value[10];
    }
}
