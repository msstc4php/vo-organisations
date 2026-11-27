<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;

/**
 * Builds the one refusal every organisation class throws. The message names the type and the reason, never the input or
 * any part of it, not even its length.
 *
 * @internal
 */
final class Rules
{
    private function __construct()
    {
    }

    /**
     * @param non-empty-string $type a display name such as "ABN"
     * @param non-empty-string $reason one of the {@see Reason} constants
     */
    public static function fail(string $type, string $reason): InvalidOrganisationIdentifierException
    {
        return new InvalidOrganisationIdentifierException(\sprintf('%s %s.', $type, $reason));
    }
}
