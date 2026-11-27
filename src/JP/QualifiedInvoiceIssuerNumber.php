<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\JP;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Japanese qualified invoice issuer registration number (適格請求書発行事業者の登録番号): `T` and thirteen digits.
 * Spaces and `-` are dropped and `t` uppercased; stored with the `T`. Branch F: the digits of a business without a
 * corporate number are not a 法人番号, and NTA's own sample numbers fail its check, so none is applied.
 *
 * @see https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/300416.pdf NTA, 適格請求書等保存方式
 * @see https://www.invoice-kohyo.nta.go.jp/files/k-web-api-kinou.pdf NTA, 適格請求書発行事業者公表システム Web-API 仕様書
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "JP qualified invoice issuer number"
 */
final class QualifiedInvoiceIssuerNumber extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 14;

    private const string TYPE = 'Japanese qualified invoice issuer number';

    /**
     * @return non-empty-string the thirteen digits after the `T`
     */
    public function digits(): string
    {
        return Slice::of($this->value, 1, 13);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '-');

        if (\preg_match('/\AT[0-9]{13}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
