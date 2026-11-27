<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * Sum of (ASCII code − 48) × weight over left-aligned characters: digits count 0-9, `A` 17 … `Z` 42, as the RFB states
 * for the alphanumeric CNPJ.
 *
 * @see docs/sources/ORGANISATIONS.md "BR CNPJ"
 *
 * @internal
 */
final class WeightedSum
{
    private function __construct()
    {
    }

    /**
     * @param string $chars digits and upper-case ASCII letters
     * @param list<positive-int> $weights one weight per character
     *
     * @return non-negative-int
     *
     * @throws LogicException when a character is not 0-9 or A-Z, or the counts differ
     */
    public static function of(string $chars, array $weights): int
    {
        if (\preg_match('/\A[0-9A-Z]+\z/', $chars) !== 1 || \strlen($chars) !== \count($weights)) {
            throw new LogicException('Malformed weighted-sum input.');
        }

        $sum = 0;
        foreach ($weights as $index => $weight) {
            $sum += (\ord($chars[$index]) - 48) * $weight;
        }

        return \max(0, $sum);
    }
}
