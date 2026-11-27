<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;

/**
 * Picks the class by length alone: 13 characters are an {@see Ogrn}, 15 an {@see Ogrnip}, 10 a {@see LegalEntityInn},
 * 9 a {@see Kpp}. Each class then enforces its own rules. Every other input, twelve digits included, gets the same
 * message, which reveals nothing about the input: it covers a length that fits no class, while a fitting length gets that
 * class's own message. The candidate set is frozen per major.
 */
final class RegistrationNumberFactory
{
    private const string REFUSAL = 'Russian registration number fits no class (OGRN 13, OGRNIP 15, legal-entity INN 10, KPP 9 characters); a person\'s INN is msstc4php/vo-documents RU\Inn.';

    private function __construct()
    {
    }

    /**
     * @throws InvalidOrganisationIdentifierException
     */
    public static function fromString(string $value): Ogrn|Ogrnip|LegalEntityInn|Kpp
    {
        return match (\strlen(Input::compact($value, ''))) {
            13 => Ogrn::from($value),
            15 => Ogrnip::from($value),
            10 => LegalEntityInn::from($value),
            9 => Kpp::from($value),
            default => throw new InvalidOrganisationIdentifierException(self::REFUSAL),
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
