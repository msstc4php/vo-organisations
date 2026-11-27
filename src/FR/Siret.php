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
 * French establishment identifier: the nine-digit SIREN and a five-digit NIC (INSEE's split). Spaces are dropped;
 * stored as fourteen digits. Branch F: the format only, INSEE publishes no check algorithm.
 *
 * @see https://www.insee.fr/fr/metadonnees/definition/c1841 INSEE, "Numéro Siret"
 * @see https://github.com/msstc4php/vo-organisations/blob/main/docs/sources/ORGANISATIONS.md "FR SIREN and SIRET"
 */
final class Siret extends AbstractStringValueObject
{
    /** The length of every stored value; frozen for 0.x. */
    public const int MAX_LENGTH = 14;

    private const string TYPE = 'SIRET';

    public function siren(): Siren
    {
        return Siren::from(Slice::of($this->value, 0, 9));
    }

    /**
     * @return non-empty-string the five-digit internal classification number
     */
    public function nic(): string
    {
        return Slice::of($this->value, 9, 5);
    }

    /**
     * @return non-empty-string the print form `732 829 320 00074`
     */
    public function formatted(): string
    {
        return $this->siren()->formatted() . ' ' . $this->nic();
    }

    #[Override]
    protected function parse(string $value): string
    {
        $value = Input::compact($value, '');

        if (\preg_match('/\A[0-9]{14}\z/', $value) !== 1) {
            throw Rules::fail(self::TYPE, Reason::INVALID_FORMAT);
        }

        return $value;
    }
}
