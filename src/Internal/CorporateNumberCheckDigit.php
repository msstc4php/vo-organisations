<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The check digit, the first character, of a Japanese corporate number: `9 − (Σ Pn × Qn mod 9)` over the 12-digit
 * base, Pn the n-th digit from the right, Qn 1 for odd n and 2 for even n.
 *
 * @see docs/sources/ORGANISATIONS.md "JP corporate number"
 *
 * @internal
 */
final class CorporateNumberCheckDigit
{
    private function __construct()
    {
    }

    /**
     * @param string $body the twelve-digit base number
     *
     * @return non-empty-string one digit, 1-9
     *
     * @throws LogicException when `$body` is not twelve digits
     */
    public static function compute(string $body): string
    {
        if (\preg_match('/\A[0-9]{12}\z/', $body) !== 1) {
            throw new LogicException('Malformed corporate number base.');
        }

        $sum = 0;
        foreach (\str_split(\strrev($body)) as $index => $char) {
            $sum += (int) $char * ($index % 2 === 0 ? 1 : 2);
        }

        return (string) (9 - $sum % 9);
    }

    public static function isValid(string $value): bool
    {
        return \preg_match('/\A[0-9]{13}\z/', $value) === 1
            && self::compute(\substr($value, 1)) === $value[0];
    }
}
