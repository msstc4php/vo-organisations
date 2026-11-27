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
 * Russian INN of an organisation: ten digits. Spaces are dropped. Branch F: the check algorithm is not published. A
 * person's twelve-digit INN is `msstc4php/vo-documents` `RU\Inn`.
 *
 * @see http://publication.pravo.gov.ru/document/0001202510090011 ФНС России, приказ ЕД-7-14/559@ of 26.06.2025, п. 2-3
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "RU INN of an organisation and KPP"
 */
final class LegalEntityInn extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 10;

    private const string TYPE = 'Russian legal-entity INN';

    /**
     * @return non-empty-string the code of the regional tax authority (positions 1-2); for a foreign organisation (`9909...`) positions 1-4 together are an FNS index
     */
    public function taxAuthorityRegionCode(): string
    {
        return Slice::of($this->value, 0, 2);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{10}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
