<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;

/**
 * Picks the class by length alone: 13 characters are an {@see Ogrn}, 15 an {@see Ogrnip}, 10 a {@see LegalEntityInn},
 * 9 a {@see Kpp}. Each class then enforces its own rules. Every other input, twelve digits included, gets the same
 * message, which reveals nothing about the input: it covers a length that fits no class, while a fitting length gets that
 * class's own message. The candidate set is frozen per major.
 */
final class RegistrationNumberFactory
{
    private const string TYPE = 'Russian registration number';

    private function __construct()
    {
    }

    /**
     * @throws InvalidOrganisationIdentifierException
     */
    public static function fromString(string $value): Ogrn|Ogrnip|LegalEntityInn|Kpp
    {
        $compact = Input::compact($value, '');

        return match (\strlen($compact)) {
            13 => Ogrn::from($compact),
            15 => Ogrnip::from($compact),
            10 => LegalEntityInn::from($compact),
            9 => Kpp::from($compact),
            default => throw Rules::fail(self::TYPE, Reason::FITS_NO_CLASS),
        };
    }

    public static function tryFromString(string $value): Ogrn|Ogrnip|LegalEntityInn|Kpp|null
    {
        try {
            return self::fromString($value);
        } catch (InvalidOrganisationIdentifierException) {
            return null;
        }
    }
}
