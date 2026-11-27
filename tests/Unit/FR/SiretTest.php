<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\FR;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\FR\Siren;
use MSSTC4PHP\ValueObject\Organisations\FR\Siret;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Siret::class)]
#[UsesClass(Siren::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class SiretTest extends TestCase
{
    public function testThePartsAndThePrintFormFollowInsee(): void
    {
        $siret = Siret::from('732 829 320 00074');

        self::assertSame('73282932000074', (string) $siret);
        self::assertTrue($siret->siren()->equals(Siren::from('732829320')));
        self::assertSame('00074', $siret->nic());
        self::assertSame('732 829 320 00074', $siret->formatted());
        self::assertTrue($siret->equals(Siret::from($siret->formatted())));
    }

    public function testAnyFinalDigitIsAccepted(): void
    {
        self::assertSame('35600000049837', (string) Siret::from('35600000049837'));
        self::assertSame('73282932000075', (string) Siret::from('73282932000075'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'thirteen digits' => ['7328293200007'];
        yield 'fifteen digits' => ['732829320000740'];
        yield 'letter' => ['7328293200007A'];
        yield 'dash separator' => ['732829320-00074'];
        yield 'trailing newline' => ["73282932000074\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('SIRET has an invalid format.', '/') . '\z/');

        Siret::from($value);
    }
}
