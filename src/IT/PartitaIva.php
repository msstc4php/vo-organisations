<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\IT;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\ItalianCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * Italian partita IVA: eleven digits, a seven-digit serial, a three-digit office code and a check digit. Spaces are
 * dropped; stored as eleven digits, leading zeros kept. The `IT` prefix is not part of the value (that is
 * `EU\VatNumber`). Branch E: a wrong check is refused.
 *
 * The rule is that of DM 23 dicembre 1976 art. 8-9 for the numeric codice fiscale of non-natural persons. The text
 * equating the partita IVA with that number was not read (the Agenzia delle Entrate brochure answered 403 on
 * 2026-11-27 UTC; residual risk: a valid number could be refused if it
 * followed another rule).
 *
 * @see https://www.gazzettaufficiale.it/atto/serie_generale/caricaArticolo?art.versione=1&art.idGruppo=0&art.flagTipoArticolo=6&art.codiceRedazionale=099A3188&art.idArticolo=1&art.idSottoArticolo=1&art.idSottoArticolo1=10&art.dataPubblicazioneGazzetta=1999-04-27&art.progressivo=0 DM 23 dicembre 1976, art. 8-9
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "IT partita IVA"
 */
final class PartitaIva extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 11;

    private const string TYPE = 'partita IVA';

    /**
     * Builds a partita IVA from the seven-digit serial and the three-digit office code, computing the check digit.
     *
     * @throws InvalidOrganisationIdentifierException when the serial is not seven digits or the office code not three
     */
    public static function fromParts(string $serialNumber, string $officeCode): self
    {
        if (\preg_match('/\A[0-9]{7}\z/', $serialNumber) !== 1 || \preg_match('/\A[0-9]{3}\z/', $officeCode) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        $body = $serialNumber . $officeCode;

        return new self($body . ItalianCheckDigit::compute($body));
    }

    /**
     * @return non-empty-string the seven-digit serial of the subject (art. 8: "numero di matricola")
     */
    public function serialNumber(): string
    {
        return Slice::of($this->value, 0, 7);
    }

    /**
     * Digits 8-10. Art. 8 calls them "il codice identificativo della provincia in cui ha sede l'ufficio che attribuisce
     * il numero"; art. 10 says "le cifre dall'ottava alla decima identificano l'ufficio".
     *
     * @return non-empty-string
     */
    public function officeCode(): string
    {
        return Slice::of($this->value, 7, 3);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{11}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        if (!ItalianCheckDigit::isValid($value)) {
            throw Rules::fail(self::TYPE, Reason::WRONG_CHECK_DIGIT);
        }

        return $value;
    }
}
