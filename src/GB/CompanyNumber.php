<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\GB;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * UK Companies House company number: eight characters, digits and capital letters. Spaces are dropped and letters
 * uppercased; leading zeros are kept, a shorter value is refused, never padded. Branch F: the format only, because the
 * guide lists prefixes (`IP`, `SP`, ...) without a layout and letter-suffixed numbers such as `IP12345R` exist; the
 * prefix is decoded by {@see self::prefix()} and never checked against the 2012 list.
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
     * @return non-empty-string|null the one or two leading letters, null when the number starts with a digit
     */
    public function prefix(): ?string
    {
        if (\preg_match('/\A[A-Z]{1,2}/', $this->value, $match) !== 1) {
            return null;
        }

        return $match[0];
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9A-Z]{8}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
