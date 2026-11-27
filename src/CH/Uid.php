<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\CH;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\UidCheckDigit;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Swiss enterprise identification number: the prefix `CHE`, eight digits and a check digit (modulus 11). The
 * separators `-`, `.` and spaces are dropped; stored as `CHE` and nine digits. Branch E: a wrong check is refused, and
 * so is a serial whose check would be 10 (never issued).
 *
 * Only the `CHE` prefix of UIDV Art. 5 is accepted; the `ADM` prefix of eCH-0097 is left out. The supplement
 * (`HR`/`RC`, `MWST`/`TVA`/`IVA`) is not part of the value and is refused.
 *
 * @see https://fedlex.data.admin.ch/filestore/fedlex.data.admin.ch/eli/cc/2011/81/20260715/de/html/fedlex-data-admin-ch-eli-cc-2011-81-20260715-de-html.html UIDV (SR 431.031) Art. 5, 8
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "CH UID"
 */
final class Uid extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 12;

    private const string TYPE = 'Swiss UID';

    private const string PREFIX = 'CHE';

    /**
     * Builds a UID from the eight-digit serial, computing the check digit.
     *
     * @throws InvalidOrganisationIdentifierException when the serial is not eight digits or its check would be 10
     */
    public static function fromParts(string $serial): self
    {
        if (\preg_match('/\A[0-9]{8}\z/', $serial) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        $check = UidCheckDigit::compute($serial);
        if ($check === null) {
            throw Rules::fail(self::TYPE, Reason::NEVER_ISSUED);
        }

        return new self(self::PREFIX . $serial . $check);
    }

    /**
     * @return non-empty-string the print form `CHE-109.322.551`
     */
    public function formatted(): string
    {
        return self::PREFIX . '-' . Slice::of($this->value, 3, 3) . '.' . Slice::of($this->value, 6, 3) . '.'
            . Slice::of($this->value, 9);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '-.');

        if (\preg_match('/\ACHE[0-9]{9}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        $digits = \substr($value, 3);
        if (UidCheckDigit::compute(\substr($digits, 0, 8)) === null) {
            throw Rules::fail(self::TYPE, Reason::NEVER_ISSUED);
        }

        if (!UidCheckDigit::isValid($digits)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
