<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\CN;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Chinese unified social credit code (统一社会信用代码): eighteen positions, the third to eighth digits and the rest
 * digits or letters (input is upper-cased). Spaces are dropped; stored as eighteen characters. Branch F: format only. The check
 * character and the restricted alphabet come from GB 32100-2015, whose text was not reached, so neither is enforced
 * and there is no `fromParts()`.
 *
 * @see https://www.gov.cn/zhengce/content/2015-06/17/content_9858.htm 国发〔2015〕33号
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "CN unified social credit code"
 */
final class UnifiedSocialCreditCode extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 18;

    private const string TYPE = 'USCC';

    /**
     * @return non-empty-string position 1
     */
    public function registrationAuthorityCode(): string
    {
        return Slice::of($this->value, 0, 1);
    }

    /**
     * @return non-empty-string position 2
     */
    public function organisationTypeCode(): string
    {
        return Slice::of($this->value, 1, 1);
    }

    /**
     * @return non-empty-string positions 3 to 8, digits
     */
    public function administrativeDivisionCode(): string
    {
        return Slice::of($this->value, 2, 6);
    }

    /**
     * @return non-empty-string positions 9 to 17
     */
    public function organisationCode(): string
    {
        return Slice::of($this->value, 8, 9);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9A-Z]{2}[0-9]{6}[0-9A-Z]{10}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
