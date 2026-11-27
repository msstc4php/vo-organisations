<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\PL;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Polish REGON: nine digits, or fourteen for a local unit (the parent's nine, a four-digit serial and a check). Spaces
 * are dropped. Branch F: the regulation names a check digit but gives no algorithm, so the format only is checked.
 *
 * @see https://web.archive.org/web/20250930072736/https://dziennikustaw.gov.pl/D2015000200901.pdf Rozporządzenie Rady Ministrów of 30.11.2015 (Dz. U. 2015 poz. 2009), § 12
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "PL REGON"
 */
final class Regon extends AbstractStringValueObject
{
    /** The length of the longest stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 14;

    private const string TYPE = 'REGON';

    public function isLocalUnit(): bool
    {
        return \strlen($this->value) === 14;
    }

    /**
     * @return self|null the nine-digit REGON of the parent entity; null for a nine-digit value
     */
    public function parentRegon(): ?self
    {
        return $this->isLocalUnit() ? new self(Slice::of($this->value, 0, 9)) : null;
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A(?:[0-9]{9}|[0-9]{14})\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
