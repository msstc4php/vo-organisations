<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\MX;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Mexican RFC of a legal entity (persona moral): twelve characters, three letters (`&` and `Ñ` allowed), the
 * incorporation date `YYMMDD`, a two-character homoclave and a last character. Spaces and `-` are dropped, letters
 * uppercased (`ñ` becomes `Ñ`, the only non-ASCII letter). Branch F: the SAT pattern `t_RFC_PM` exactly, no algorithm
 * for the homoclave is published. `MAX_LENGTH` counts characters, not bytes.
 *
 * @see http://www.sat.gob.mx/sitio_internet/cfd/tipoDatos/tdCFDI/tdCFDI.xsd SAT, tdCFDI.xsd, `t_RFC_PM`
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "MX RFC of a legal entity"
 */
final class LegalEntityRfc extends AbstractStringValueObject
{
    /** The length of every stored value, in characters; frozen for 0.x. */
    public const int MAX_LENGTH = 12;

    private const string TYPE = 'legal-entity RFC';

    /**
     * @return non-empty-string the incorporation date as `YYMMDD`; the century is not part of the value
     */
    public function incorporationDateDigits(): string
    {
        return Slice::of(\mb_substr($this->value, 3), 0, 6);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = \str_replace('ñ', 'Ñ', Input::compact($value, '-'));

        if (\preg_match(
            '/\A[A-Z&Ñ]{3}[0-9]{2}(?:0[1-9]|1[012])(?:0[1-9]|[12][0-9]|3[01])[A-Z0-9]{2}[0-9A]\z/u',
            $value,
        ) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
