<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\AU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AcnCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Australian Company Number: nine digits, the last a check. Spaces are dropped; leading zeros are kept. Branch E: a
 * wrong check is refused. ARBN and ARSN use the same formula but are not modelled.
 *
 * @see https://web.archive.org/web/20221110042225/https://asic.gov.au/for-business/registering-a-company/steps-to-register-a-company/australian-company-numbers/australian-company-number-digit-check/ ASIC, "Australian Company Number digit check" (archive copy)
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "AU ACN"
 */
final class Acn extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 9;

    private const string TYPE = 'ACN';

    /**
     * Builds an ACN from its first eight digits, computing the check digit.
     *
     * @throws InvalidOrganisationIdentifierException when the body is not eight digits
     */
    public static function fromParts(string $body): self
    {
        if (\preg_match('/\A[0-9]{8}\z/', $body) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self($body . AcnCheckDigit::compute($body));
    }

    /**
     * @return non-empty-string the print form `000 000 019`
     */
    public function formatted(): string
    {
        return Slice::of($this->value, 0, 3) . ' ' . Slice::of($this->value, 3, 3) . ' ' . Slice::of($this->value, 6);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{9}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if (!AcnCheckDigit::isValid($value)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
