<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\RU;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Russian KPP (tax registration reason code): four digits of the tax office, two characters of the reason (digit or
 * Latin capital letter), three digits of the serial. Spaces are dropped. Branch F: there is no check character, and
 * the numeric ranges of the reason are not enforced.
 *
 * @see http://publication.pravo.gov.ru/document/0001202510090011 ФНС России, приказ ЕД-7-14/559@ of 26.06.2025, п. 3
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "RU INN of an organisation and KPP"
 */
final class Kpp extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 9;

    private const string TYPE = 'KPP';

    /**
     * @return non-empty-string
     */
    public function taxOfficeCode(): string
    {
        return Slice::of($this->value, 0, 4);
    }

    /**
     * @return non-empty-string
     */
    public function reasonCode(): string
    {
        return Slice::of($this->value, 4, 2);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{4}[0-9A-Z]{2}[0-9]{3}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
