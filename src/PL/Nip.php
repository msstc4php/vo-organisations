<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\PL;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\PolishTaxNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Polish tax identification number: ten digits. `-` and spaces are dropped. Branch R: the format is enforced, the
 * tenth digit is only reported by {@see self::hasValidCheckDigit()}, from the Austrian BMF's publication of the Polish
 * rule. The `PL` prefix belongs to `EU\VatNumber` and is refused here.
 *
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "PL NIP"
 */
final class Nip extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 10;

    private const string TYPE = 'NIP';

    public function hasValidCheckDigit(): bool
    {
        return PolishTaxNumberCheckDigit::isValid($this->value);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '-');

        if (\preg_match('/\A[0-9]{10}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
