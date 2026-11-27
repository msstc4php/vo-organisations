<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\BR;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\CnpjCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Brazilian CNPJ, numeric or alphanumeric: twelve digits or upper-case letters and two check digits (modulus 11 over
 * ASCII - 48). The separators `.`, `/`, `-` and spaces are dropped; stored as fourteen characters. Branch E: a wrong
 * check is refused; all-digit numbers stay valid.
 *
 * There is deliberately no `isHeadOffice()`: the order `0001` no longer identifies the head office (RFB FAQ q. 25).
 *
 * @see https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf RFB, "CNPJ Alfanumérico - Perguntas e Respostas"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "BR CNPJ"
 */
final class Cnpj extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 14;

    private const string TYPE = 'CNPJ';

    /**
     * Builds a CNPJ from the eight-character root and the four-character order, computing the check digits.
     *
     * @throws InvalidOrganisationIdentifierException when the parts are not eight and four digits or upper-case letters
     */
    public static function fromParts(string $root, string $order): self
    {
        if (\preg_match('/\A[0-9A-Z]{8}\z/', $root) !== 1 || \preg_match('/\A[0-9A-Z]{4}\z/', $order) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        $body = $root . $order;

        return new self($body . CnpjCheckDigits::compute($body));
    }

    /**
     * @return non-empty-string the first eight characters
     */
    public function root(): string
    {
        return Slice::of($this->value, 0, 8);
    }

    /**
     * @return non-empty-string characters nine to twelve
     */
    public function order(): string
    {
        return Slice::of($this->value, 8, 4);
    }

    public function isAlphanumeric(): bool
    {
        return \preg_match('/[A-Z]/', $this->value) === 1;
    }

    /**
     * @return non-empty-string the print form `12.ABC.345/01DE-35`
     */
    public function formatted(): string
    {
        return Slice::of($this->value, 0, 2) . '.' . Slice::of($this->value, 2, 3) . '.'
            . Slice::of($this->value, 5, 3) . '/' . Slice::of($this->value, 8, 4) . '-' . Slice::of($this->value, 12);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, './-');

        if (\preg_match('/\A[0-9A-Z]{12}[0-9]{2}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if (!CnpjCheckDigits::isValid($value)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
