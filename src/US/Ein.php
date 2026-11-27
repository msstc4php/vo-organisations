<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\US;

use MSSTC4PHP\ValueObject\Organisations\Internal\EinPrefixes;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * US employer identification number: nine digits, the first two the IRS prefix. The separator `-` and spaces are
 * dropped; stored as nine digits. Branch F: the format only, the IRS publishes no check digit; whether the prefix is
 * in the IRS table is reported by {@see self::isAssignedPrefix()} and never refused.
 *
 * @see https://www.irs.gov/businesses/small-businesses-self-employed/how-eins-are-assigned-and-valid-ein-prefixes IRS, "How EINs are assigned and valid EIN prefixes"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "US EIN"
 */
final class Ein extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 9;

    private const string TYPE = 'EIN';

    /**
     * @return non-empty-string the two-digit IRS prefix
     */
    public function prefix(): string
    {
        return Slice::of($this->value, 0, 2);
    }

    public function isAssignedPrefix(): bool
    {
        return EinPrefixes::isAssigned($this->prefix());
    }

    /**
     * @return non-empty-string the print form `12-3456789`
     */
    public function formatted(): string
    {
        return $this->prefix() . '-' . Slice::of($this->value, 2, 7);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '-');

        if (\preg_match('/\A[0-9]{9}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
