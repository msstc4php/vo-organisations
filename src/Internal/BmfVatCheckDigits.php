<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The national check digits of the EU VAT numbers whose construction rules the Austrian BMF publishes with each Member
 * State's consent. A prefix without a published rule gives null, and so does an IE shape no published version covers; a
 * body that does not have the shape a rule computes on gives false. Conditions that are not check digits (allocation
 * ranges, first digit not 0, suffix ranges) are not part of any report here.
 *
 * @see docs/sources/ORGANISATIONS.md "BMF UID construction rules"
 *
 * @internal
 */
final class BmfVatCheckDigits
{
    private function __construct()
    {
    }

    /**
     * @param string $prefix the VIES prefix
     * @param string $body the national body, as `ViesFormats` matched it
     */
    public static function report(string $prefix, string $body): ?bool
    {
        return match ($prefix) {
            'AT' => self::austrian($body),
            'BE' => self::belgian($body),
            'DE' => self::german($body),
            'DK' => self::danish($body),
            'EE' => self::estonian($body),
            'FI' => self::finnish($body),
            'HU' => self::hungarian($body),
            'IE' => IrishVatCheckDigit::report($body),
            'IT' => ItalianCheckDigit::isValid($body),
            'LT' => LithuanianVatCheckDigit::isValid($body),
            'LU' => self::luxembourgish($body),
            'NL' => DutchVatCheckDigit::isValid($body),
            'PL' => PolishTaxNumberCheckDigit::isValid($body),
            'PT' => self::portuguese($body),
            'SE' => self::swedish($body),
            'SI' => self::slovenian($body),
            'SK' => self::slovak($body),
            'XI' => UkVatCheckDigit::report($body),
            default => null,
        };
    }

    private static function austrian(string $body): bool
    {
        if (\preg_match('/\AU[0-9]{8}\z/', $body) !== 1) {
            return false;
        }

        $total = self::alternating(\substr($body, 1, 7), 1) + 4;

        return (string) ((10 - $total % 10) % 10) === $body[8];
    }

    private static function belgian(string $body): bool
    {
        if (\preg_match('/\A[0-9]{10}\z/', $body) !== 1) {
            return false;
        }

        return (int) \substr($body, 8) === 97 - Remainder::of(\substr($body, 0, 8), 97);
    }

    private static function german(string $body): bool
    {
        if (\preg_match('/\A[0-9]{9}\z/', $body) !== 1) {
            return false;
        }

        $product = 10;
        foreach (\str_split(\substr($body, 0, 8)) as $char) {
            $sum = (int) $char + $product;
            $rest = $sum % 10;
            $product = 2 * ($rest === 0 ? 10 : $rest) % 11;
        }

        $result = 11 - $product;

        return (string) ($result === 10 ? 0 : $result) === $body[8];
    }

    private static function danish(string $body): bool
    {
        return \preg_match('/\A[0-9]{8}\z/', $body) === 1
            && WeightedSum::of($body, [2, 7, 6, 5, 4, 3, 2, 1]) % 11 === 0;
    }

    private static function estonian(string $body): bool
    {
        if (\preg_match('/\A[0-9]{9}\z/', $body) !== 1) {
            return false;
        }

        $sum = WeightedSum::of(\substr($body, 0, 8), [3, 7, 1, 3, 7, 1, 3, 7]);

        return (string) ((10 - $sum % 10) % 10) === $body[8];
    }

    private static function finnish(string $body): bool
    {
        if (\preg_match('/\A[0-9]{8}\z/', $body) !== 1) {
            return false;
        }

        $remainder = WeightedSum::of(\substr($body, 0, 7), [7, 9, 10, 5, 8, 4, 2]) % 11;

        return $remainder !== 1 && (string) ($remainder === 0 ? 0 : 11 - $remainder) === $body[7];
    }

    private static function hungarian(string $body): bool
    {
        if (\preg_match('/\A[0-9]{8}\z/', $body) !== 1) {
            return false;
        }

        $units = WeightedSum::of(\substr($body, 0, 7), [9, 7, 3, 1, 9, 7, 3]) % 10;

        return (string) ($units === 0 ? 0 : 10 - $units) === $body[7];
    }

    private static function luxembourgish(string $body): bool
    {
        return \preg_match('/\A[0-9]{8}\z/', $body) === 1
            && \sprintf('%02d', Remainder::of(\substr($body, 0, 6), 89)) === \substr($body, 6);
    }

    private static function portuguese(string $body): bool
    {
        if (\preg_match('/\A[0-9]{9}\z/', $body) !== 1) {
            return false;
        }

        $result = 11 - WeightedSum::of(\substr($body, 0, 8), [9, 8, 7, 6, 5, 4, 3, 2]) % 11;

        return (string) ($result >= 10 ? 0 : $result) === $body[8];
    }

    private static function swedish(string $body): bool
    {
        if (\preg_match('/\A[0-9]{12}\z/', $body) !== 1) {
            return false;
        }

        $total = self::alternating(\substr($body, 0, 9), 0);

        return (string) ((10 - $total % 10) % 10) === $body[9];
    }

    private static function slovenian(string $body): bool
    {
        if (\preg_match('/\A[0-9]{8}\z/', $body) !== 1) {
            return false;
        }

        $result = 11 - WeightedSum::of(\substr($body, 0, 7), [8, 7, 6, 5, 4, 3, 2]) % 11;

        return $result !== 11 && (string) ($result === 10 ? 0 : $result) === $body[7];
    }

    private static function slovak(string $body): bool
    {
        return \preg_match('/\A[0-9]{10}\z/', $body) === 1 && Remainder::of($body, 11) === 0;
    }

    /**
     * `INT(d / 5) + (d * 2) modulo 10` for the digits at the given parity of position, the digit itself for the others.
     *
     * @param 0|1 $doubledParity
     *
     * @return non-negative-int
     */
    private static function alternating(string $digits, int $doubledParity): int
    {
        $total = 0;
        foreach (\str_split($digits) as $index => $char) {
            $digit = (int) $char;
            $total += $index % 2 === $doubledParity ? \intdiv($digit, 5) + $digit * 2 % 10 : $digit;
        }

        return \max(0, $total);
    }
}
