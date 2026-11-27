<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\RegistrationNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Russian OGRNIP: fifteen digits, the first 3, the last the check (last digit of the remainder of the preceding
 * fourteen-digit number divided by 13). Spaces are dropped. Branch E: a wrong check is refused. Sole-trader numbers are
 * public register data and are not masked.
 *
 * @see http://publication.pravo.gov.ru/document/0001201801170015 Минфин России, приказ 165н of 30.10.2017, п. 7
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "RU OGRN and OGRNIP"
 */
final class Ogrnip extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 15;

    private const string TYPE = 'OGRNIP';

    /**
     * Builds an OGRNIP from its first fourteen digits, computing the check digit.
     *
     * @throws InvalidOrganisationIdentifierException when the body is not fourteen digits starting with 3
     */
    public static function fromParts(string $body): self
    {
        if (\preg_match('/\A3[0-9]{13}\z/', $body) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return new self($body . RegistrationNumberCheckDigit::compute($body, 13));
    }

    /**
     * @return non-empty-string the last two digits of the registration year, no century
     */
    public function registrationYearDigits(): string
    {
        return Slice::of($this->value, 1, 2);
    }

    /**
     * @return non-empty-string
     */
    public function regionCode(): string
    {
        return Slice::of($this->value, 3, 2);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A3[0-9]{14}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if (!RegistrationNumberCheckDigit::isValid($value, 13)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
