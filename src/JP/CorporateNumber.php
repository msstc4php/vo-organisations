<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\JP;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\CorporateNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Japanese corporate number (法人番号): thirteen digits, the check digit first and a twelve-digit base number after
 * it. Spaces and `-` are dropped. Branch E: a wrong check is refused.
 *
 * @see https://www.houjin-bangou.nta.go.jp/documents/houjinbangounokousei.pdf NTA, 「法人番号の構成」
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "JP corporate number"
 */
final class CorporateNumber extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 13;

    private const string TYPE = 'Japanese corporate number';

    /**
     * Builds a corporate number from the twelve-digit base, computing the check digit.
     *
     * @throws InvalidOrganisationIdentifierException when the base is not twelve digits
     */
    public static function fromParts(string $baseNumber): self
    {
        if (\preg_match('/\A[0-9]{12}\z/', $baseNumber) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self(CorporateNumberCheckDigit::compute($baseNumber) . $baseNumber);
    }

    /**
     * @return non-empty-string the twelve-digit base number
     */
    public function baseNumber(): string
    {
        return Slice::of($this->value, 1, 12);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '-');

        if (\preg_match('/\A[0-9]{13}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if (!CorporateNumberCheckDigit::isValid($value)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
