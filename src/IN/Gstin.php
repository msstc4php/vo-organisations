<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\IN;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Indian GST identification number: fifteen characters, the state code (two digits), the PAN of the legal entity (ten
 * characters), the entity code (two characters) and a check character. Spaces are dropped and letters uppercased.
 * Branch F: only the shape is checked; the check algorithm, a fixed `Z` and the state-code list have no official text
 * that was read.
 *
 * @see https://gstcouncil.gov.in/sites/default/files/e-version-gst-flyers/Registration_under_GST_Law_new.pdf GST Council, "Registration under GST Law"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "IN GSTIN"
 */
final class Gstin extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 15;

    private const string TYPE = 'GSTIN';

    /**
     * @return non-empty-string the two-digit state code
     */
    public function stateCode(): string
    {
        return Slice::of($this->value, 0, 2);
    }

    /**
     * @return non-empty-string the ten characters of the legal entity's PAN
     */
    public function pan(): string
    {
        return Slice::of($this->value, 2, 10);
    }

    /**
     * @return non-empty-string the two entity-code characters, as the flyer counts them
     */
    public function entityCode(): string
    {
        return Slice::of($this->value, 12, 2);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{2}[0-9A-Z]{13}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
