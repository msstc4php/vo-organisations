<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\EU;

use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Organisations\Internal\BmfVatCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\ViesFormats;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * VAT identification number of a VIES Member State: the two-letter prefix and the national body, stored together
 * without separators. Greece is `EL` and Northern Ireland `XI`; `GR`, `GB` and a number without a prefix are refused
 * (a bare number is ambiguous, so none is guessed). Spaces, `.` and `-` are dropped. Branch F: the shape of the VIES
 * table only; {@see self::hasValidCheckDigit()} reports the national check and is null for a prefix
 * whose rule is unpublished. A UK number is `GB\VatNumber`.
 *
 * @see https://ec.europa.eu/taxation_customs/vies/ Commission, VIES "VAT identification number structure"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "EU VAT number (VIES)"
 */
final class VatNumber extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 14;

    private const string TYPE = 'EU VAT number';

    /**
     * @return non-empty-string the prefix as VIES prints it: `EL` for Greece, `XI` for Northern Ireland
     */
    public function countryPrefix(): string
    {
        return Slice::of($this->value, 0, 2);
    }

    public function country(): CountryCode
    {
        return match ($this->countryPrefix()) {
            'EL' => CountryCode::GR,
            'XI' => CountryCode::GB,
            default => CountryCode::from($this->countryPrefix()),
        };
    }

    /**
     * @return non-empty-string
     */
    public function nationalNumber(): string
    {
        return Slice::of($this->value, 2, self::MAX_LENGTH);
    }

    /**
     * Reports the check digit of the national rule, never enforced: the Italian rule (DM 23 dicembre 1976, art. 8-9)
     * and the rules the Austrian BMF publishes with each state's consent (AT, BE, DE, DK, EE, FI, HU, IE, LT, LU, NL,
     * PL, PT, SE, SI, SK and XI). Null for every other prefix, and for an `XI` number of the `GD` / `HA` form, for
     * which the BMF text gives no check.
     */
    public function hasValidCheckDigit(): ?bool
    {
        return BmfVatCheckDigits::report($this->countryPrefix(), $this->nationalNumber());
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '.-');

        if (\preg_match('/\A[A-Z]{2}/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::NO_PREFIX);
        }

        $pattern = ViesFormats::pattern(\substr($value, 0, 2));

        if ($pattern === null) {
            throw Rules::fail(self::TYPE, Reason::UNKNOWN_PREFIX);
        }

        if (\preg_match($pattern, \substr($value, 2)) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
