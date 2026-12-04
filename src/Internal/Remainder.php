<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * Remainder of a decimal string, digit by digit, so no bcmath is needed and a leading zero is harmless.
 *
 * @internal
 */
final class Remainder
{
    private function __construct()
    {
    }

    /**
     * @param non-empty-string $digits
     * @param positive-int $modulus
     *
     * @return non-negative-int
     *
     * @throws LogicException when `$digits` is not a non-empty run of ASCII digits
     */
    public static function of(string $digits, int $modulus): int
    {
        if (\preg_match('/\A[0-9]+\z/', $digits) !== 1) {
            throw new LogicException('Malformed remainder input.');
        }

        $remainder = 0;
        foreach (\str_split($digits) as $digit) {
            $remainder = \max(0, $remainder * 10 + (int) $digit) % $modulus;
        }

        return $remainder;
    }
}
