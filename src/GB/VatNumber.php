<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\GB;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\UkVatCheckDigit;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * UK VAT registration number: nine digits, twelve digits for a branch trader, `GD` and three digits for a government
 * department, `HA` and three digits for a health authority. Spaces and a leading `GB` are dropped; stored without the
 * prefix. Northern Ireland (`XI`) is `EU\VatNumber`. Branch R: the format is enforced, the check digits are only
 * reported by {@see self::hasValidCheckDigit()}.
 *
 * @see https://ec.europa.eu/taxation_customs/vies/ Commission, VIES "VAT identification number structure"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "GB VAT number"
 */
final class VatNumber extends AbstractStringValueObject
{
    /** The longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 12;

    private const string TYPE = 'UK VAT number';

    public function isBranchTraderNumber(): bool
    {
        return \strlen($this->value) === 12;
    }

    public function isGovernmentDepartment(): bool
    {
        return \str_starts_with($this->value, 'GD');
    }

    public function isHealthAuthority(): bool
    {
        return \str_starts_with($this->value, 'HA');
    }

    /**
     * Reports the MOD97 / MOD9755 check of the BMF text (a branch number on its first nine digits), never enforced.
     * Null for the `GD` / `HA` forms, because the text gives no check for them.
     */
    public function hasValidCheckDigit(): ?bool
    {
        return UkVatCheckDigit::report($this->value);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\str_starts_with($value, 'GB')) {
            $value = \substr($value, 2);
        }

        if (\preg_match('/\A(?:[0-9]{9}|[0-9]{12}|(?:GD|HA)[0-9]{3})\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
