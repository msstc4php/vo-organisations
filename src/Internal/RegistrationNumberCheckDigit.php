<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * The control digit of a Russian OGRN (modulus 11, 12-digit body) or OGRNIP (modulus 13, 14-digit body): the last
 * digit of the remainder of the preceding number.
 *
 * @see docs/sources/ORGANISATIONS.md "RU OGRN and OGRNIP" (Минфин России 165н of 30.10.2017, п. 7)
 *
 * @internal
 */
final class RegistrationNumberCheckDigit
{
    private function __construct()
    {
    }

    /**
     * @param string $body 12 digits for modulus 11, 14 digits for modulus 13
     * @param 11|13 $modulus
     *
     * @return non-empty-string one digit
     *
     * @throws LogicException when `$body` has the wrong length or is not all digits
     */
    public static function compute(string $body, int $modulus): string
    {
        $length = $modulus === 11 ? 12 : 14;
        if (\strlen($body) !== $length || !\is_numeric($body) || \preg_match('/\A[0-9]+\z/', $body) !== 1) {
            throw new LogicException('Malformed registration number body.');
        }

        return (string) (Remainder::of($body, $modulus) % 10);
    }

    /**
     * @param 11|13 $modulus
     */
    public static function isValid(string $value, int $modulus): bool
    {
        $length = $modulus === 11 ? 13 : 15;

        return \strlen($value) === $length
            && \preg_match('/\A[0-9]+\z/', $value) === 1
            && self::compute(\substr($value, 0, $length - 1), $modulus) === $value[$length - 1];
    }
}
