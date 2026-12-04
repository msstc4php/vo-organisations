<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The two check digits (C8 C9) of a UK or Northern Irish VAT number: `8 7 6 5 4 3 2` over C1..C7 plus C8C9 as a
 * two-digit number must be 0 modulo 97 (MOD97) or, with 55 added, 0 modulo 97 (MOD9755). A twelve-digit branch number
 * is checked on its first nine digits. The BMF text gives no check for `GD` / `HA` numbers, so those report null.
 * The excluded C1..C7 ranges and the `>000` conditions are not part of the report.
 *
 * @see docs/sources/ORGANISATIONS.md "BMF UID construction rules", GB (BMF pp. 8-9) and XI (BMF pp. 32-33)
 *
 * @internal
 */
final class UkVatCheckDigit
{
    private function __construct()
    {
    }

    /**
     * @param string $body the number without `GB` / `XI`
     */
    public static function report(string $body): ?bool
    {
        if (\preg_match('/\A(?:GD|HA)[0-9]{3}\z/', $body) === 1) {
            return null;
        }

        if (\preg_match('/\A(?:[0-9]{9}|[0-9]{12})\z/', $body) !== 1) {
            return false;
        }

        $total = WeightedSum::of(\substr($body, 0, 7), [8, 7, 6, 5, 4, 3, 2]) + (int) \substr($body, 7, 2);

        return $total % 97 === 0 || ($total + 55) % 97 === 0;
    }
}
