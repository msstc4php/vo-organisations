<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\FR;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use Override;

/**
 * French legal-unit identifier: nine digits, the ninth a check digit INSEE publishes no algorithm for. Spaces are
 * dropped; stored as nine digits. Branch F: the format only.
 *
 * @see https://www.insee.fr/fr/metadonnees/definition/c2047 INSEE, "Numéro Siren"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "FR SIREN and SIRET"
 */
final class Siren extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 9;

    private const string TYPE = 'SIREN';

    /**
     * @return non-empty-string the print form `732 829 320`
     */
    public function formatted(): string
    {
        return Slice::of($this->value, 0, 3) . ' ' . Slice::of($this->value, 3, 3) . ' ' . Slice::of($this->value, 6, 3);
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{9}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
