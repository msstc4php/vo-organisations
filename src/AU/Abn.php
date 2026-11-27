<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\AU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AbnCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Australian Business Number: eleven digits, the two leading ones a check (modulus 89). Spaces are dropped; stored as
 * eleven digits. Branch E: a wrong check is refused, a first digit 0 included.
 *
 * @see https://abr.business.gov.au/Help/AbnFormat ABR, "Format of the ABN"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "AU ABN"
 */
final class Abn extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 11;

    private const string TYPE = 'ABN';

    /**
     * Builds an ABN from the nine digits after the check digits, computing them.
     *
     * @throws InvalidOrganisationIdentifierException when the body is not nine digits
     */
    public static function fromParts(string $body): self
    {
        if (\preg_match('/\A[0-9]{9}\z/', $body) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self(AbnCheckDigits::compute($body) . $body);
    }

    /**
     * @return non-empty-string the print form `51 824 753 556`
     */
    public function formatted(): string
    {
        return Slice::of($this->value, 0, 2) . ' ' . Slice::of($this->value, 2, 3) . ' '
            . Slice::of($this->value, 5, 3) . ' ' . Slice::of($this->value, 8);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{11}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if (!AbnCheckDigits::isValid($value)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
