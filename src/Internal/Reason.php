<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

/**
 * The refusal reasons, each the tail of an exception message: "<type> <reason>.".
 *
 * @internal
 */
final class Reason
{
    public const string INVALID_FORMAT = 'has an invalid format';

    public const string WRONG_CHECK_DIGIT = 'has a wrong check digit';

    public const string WRONG_CHECK_CHARACTER = 'has a wrong check character';

    public const string NEVER_ISSUED = 'has a check digit that is never issued';

    public const string NO_PREFIX = 'has no country prefix';

    public const string UNKNOWN_PREFIX = 'has an unknown country prefix';

    private function __construct()
    {
    }
}
