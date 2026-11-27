<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\GB;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * UK Companies House company number: eight digits, or two characters (letters, or `R0`) and six digits. Spaces are
 * dropped and letters uppercased; leading zeros are kept, a shorter value is refused, never padded. Branch F: the
 * format only; the prefix is decoded by {@see self::prefix()} and never checked against the 2012 list.
 *
 * @see https://assets.publishing.service.gov.uk/media/5d08c0f340f0b6094a379078/uniformResourceIdentifiersCustomerGuide.pdf Companies House, URI Customer Guide v1.1
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "GB company number"
 */
final class CompanyNumber extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 8;

    private const string TYPE = 'UK company number';

    /**
     * @return non-empty-string|null the two-character prefix, null when the number is all digits
     */
    public function prefix(): ?string
    {
        if (\ctype_digit($this->value)) {
            return null;
        }

        return Slice::of($this->value, 0, 2);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A(?:[0-9]{8}|[A-Z0-9]{2}[0-9]{6})\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
