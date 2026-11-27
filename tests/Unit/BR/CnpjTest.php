<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\BR;

use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\CnpjCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Cnpj::class)]
#[UsesClass(CnpjCheckDigits::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
#[UsesClass(WeightedSum::class)]
final class CnpjTest extends TestCase
{
    public function testTheAlphanumericExampleIsStoredCompactAndFormattedBack(): void
    {
        $cnpj = Cnpj::from('12.abc.345/01de-35');

        self::assertSame('12ABC34501DE35', (string) $cnpj);
        self::assertSame('12ABC345', $cnpj->root());
        self::assertSame('01DE', $cnpj->order());
        self::assertTrue($cnpj->isAlphanumeric());
        self::assertSame('12.ABC.345/01DE-35', $cnpj->formatted());
        self::assertSame((string) $cnpj, (string) Cnpj::from($cnpj->formatted()));
    }

    public function testSpacesAndMixedSeparatorsAreDropped(): void
    {
        self::assertSame('12ABC34501DE35', (string) Cnpj::from(' 12 abc.345 /01de - 35 '));
    }

    public function testANumericCnpjStaysValid(): void
    {
        $cnpj = Cnpj::from('11.222.333/0001-81');

        self::assertSame('11222333000181', (string) $cnpj);
        self::assertFalse($cnpj->isAlphanumeric());
        self::assertSame('11.222.333/0001-81', $cnpj->formatted());
    }

    public function testFromPartsComputesTheCheckDigits(): void
    {
        self::assertSame('11222333000009', (string) Cnpj::fromParts('11222333', '0000'));
        self::assertSame('12ABC34501DE35', (string) Cnpj::fromParts('12ABC345', '01DE'));
    }

    public function testAWrongCheckIsRefusedWithTheFixedMessage(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('CNPJ has a wrong check digit.', '/') . '\z/');

        Cnpj::from('12ABC34501DE36');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'thirteen characters' => ['12ABC34501DE3'];
        yield 'fifteen characters' => ['12ABC34501DE355'];
        yield 'letter in position 13' => ['12ABC34501DEA5'];
        yield 'letter in position 14' => ['12ABC34501DE3A'];
        yield 'underscore' => ['12_ABC34501DE35'];
        yield 'lower-case non-ASCII' => ['12ABC34501DÉ35'];
        yield 'trailing newline' => ["12ABC34501DE35\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);

        try {
            Cnpj::from($value);
        } catch (InvalidOrganisationIdentifierException $e) {
            self::assertSame('CNPJ has an invalid format.', $e->getMessage());

            throw $e;
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function malformedParts(): iterable
    {
        yield 'short root' => ['1122233', '0001'];
        yield 'long root' => ['112223330', '0001'];
        yield 'short order' => ['11222333', '001'];
        yield 'long order' => ['11222333', '00011'];
        yield 'lower-case root' => ['12abc345', '01DE'];
        yield 'lower-case order' => ['12ABC345', '01de'];
        yield 'trailing newline in root' => ["1122233\n", '0001'];
        yield 'trailing newline in order' => ['11222333', "001\n"];
    }

    #[DataProvider('malformedParts')]
    public function testFromPartsRefusesMalformedParts(string $root, string $order): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('CNPJ has an invalid format.', '/') . '\z/');

        Cnpj::fromParts($root, $order);
    }
}
