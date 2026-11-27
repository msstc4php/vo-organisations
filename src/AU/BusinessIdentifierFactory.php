<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\AU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;

/**
 * Picks the class by length alone: eleven digits are an {@see Abn}, nine an {@see Acn}. Each class then enforces its own
 * check, so a nine-digit value with a wrong ACN check is refused. The candidate set is frozen per major.
 */
final class BusinessIdentifierFactory
{
    private function __construct()
    {
    }

    /**
     * @throws InvalidOrganisationIdentifierException
     */
    public static function fromString(string $value): Abn|Acn
    {
        return match (\strlen(Input::compact($value, ''))) {
            11 => Abn::from($value),
            9 => Acn::from($value),
            default => throw Rules::fail('Australian business identifier', Reason::INVALID_FORMAT),
        };
    }

    public static function tryFromString(string $value): Abn|Acn|null
    {
        try {
            return self::fromString($value);
        } catch (InvalidOrganisationIdentifierException) {
            return null;
        }
    }
}
