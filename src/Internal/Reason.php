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

    public const string FITS_NO_CLASS = 'fits no class (OGRN 13, OGRNIP 15, legal-entity INN 10, KPP 9 characters); a person\'s INN is msstc4php/vo-documents RU\Inn';

    private function __construct()
    {
    }
}
