<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\IT;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\ItalianCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\IT\PartitaIva;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PartitaIva::class)]
#[UsesClass(ItalianCheckDigit::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class PartitaIvaTest extends TestCase
{
    public function testLeadingZerosAreKeptAndPartsDecoded(): void
    {
        $iva = PartitaIva::from('007 4311 0157');

        self::assertSame('00743110157', (string) $iva);
        self::assertSame('0074311', $iva->serialNumber());
        self::assertSame('015', $iva->officeCode());
    }

    public function testFromPartsComputesTheCheckDigit(): void
    {
        self::assertSame('00743110157', (string) PartitaIva::fromParts('0074311', '015'));
    }

    public function testAWrongCheckIsRefused(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('partita IVA has a wrong check digit.', '/') . '\z/');

        PartitaIva::from('00743110158');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'zero lost' => ['743110157'];
        yield 'ten digits' => ['0743110157'];
        yield 'twelve digits' => ['007431101570'];
        yield 'country prefix' => ['IT00743110157'];
        yield 'dash' => ['0074311-0157'];
        yield 'trailing newline' => ["00743110157\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('partita IVA has an invalid format.', '/') . '\z/');

        PartitaIva::from($value);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function malformedParts(): iterable
    {
        yield 'short serial' => ['007431', '015'];
        yield 'long serial' => ['00743111', '015'];
        yield 'short office' => ['0074311', '01'];
        yield 'long office' => ['0074311', '0150'];
        yield 'letter' => ['007431X', '015'];
        yield 'newline serial' => ["0074311\n", '015'];
        yield 'newline office' => ['0074311', "015\n"];
    }

    #[DataProvider('malformedParts')]
    public function testFromPartsRefusesMalformedParts(string $serial, string $office): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('partita IVA has an invalid format.', '/') . '\z/');

        PartitaIva::fromParts($serial, $office);
    }
}
