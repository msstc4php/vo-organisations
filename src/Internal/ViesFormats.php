<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The national-body shapes of the VIES table, one regular expression per prefix, matching the body after the prefix.
 *
 * @see docs/sources/ORGANISATIONS.md "EU VAT number (VIES)"
 *
 * @internal
 */
final class ViesFormats
{
    private function __construct()
    {
    }

    /**
     * @return non-empty-string|null a pattern for the body without the prefix, null for a prefix VIES does not list
     */
    public static function pattern(string $prefix): ?string
    {
        return match ($prefix) {
            'AT' => '/\AU[0-9]{8}\z/',
            'BE' => '/\A[01][0-9]{9}\z/',
            'BG' => '/\A[0-9]{9,10}\z/',
            'CY' => '/\A[0-9]{8}[A-Z]\z/',
            'CZ' => '/\A[0-9]{8,10}\z/',
            'DE', 'EE', 'EL', 'PT' => '/\A[0-9]{9}\z/',
            'DK', 'FI', 'HU', 'LU', 'MT', 'SI' => '/\A[0-9]{8}\z/',
            'ES' => '/\A(?:[A-Z][0-9]{7}[A-Z0-9]|[0-9]{8}[A-Z])\z/',
            'FR' => '/\A[A-Z0-9]{2}[0-9]{9}\z/',
            'HR', 'IT', 'LV' => '/\A[0-9]{11}\z/',
            'IE' => '/\A(?:[0-9][A-Z0-9+*][0-9]{5}[A-Z]|[0-9]{7}[A-Z]{2})\z/',
            'LT' => '/\A(?:[0-9]{9}|[0-9]{12})\z/',
            'NL' => '/\A[A-Z0-9+*]{12}\z/',
            'PL', 'SK' => '/\A[0-9]{10}\z/',
            'RO' => '/\A[0-9]{2,10}\z/',
            'SE' => '/\A[0-9]{12}\z/',
            'XI' => '/\A(?:[0-9]{9}|[0-9]{12}|(?:GD|HA)[0-9]{3})\z/',
            default => null,
        };
    }
}
