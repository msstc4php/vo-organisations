<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\PL;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\PolishTaxNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use MSSTC4PHP\ValueObject\Organisations\PL\Nip;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Nip::class)]
#[UsesClass(Input::class)]
#[UsesClass(PolishTaxNumberCheckDigit::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(WeightedSum::class)]
final class NipTest extends TestCase
{
    public function testSeparatedInputIsCompacted(): void
    {
        self::assertSame('1234563218', (string) Nip::from('123-456-32-18'));
        self::assertSame('1234563218', (string) Nip::from(' 123 456 32 18 '));
    }

    public function testTheCheckIsReportedNotEnforced(): void
    {
        self::assertSame('1234563219', (string) Nip::from('1234563219'));
        self::assertTrue(Nip::from('5260001246')->hasValidCheckDigit());
        self::assertTrue(Nip::from('526-000-12-46')->hasValidCheckDigit());
        self::assertFalse(Nip::from('5260001247')->hasValidCheckDigit());
        self::assertFalse(Nip::from('4230964070')->hasValidCheckDigit());
    }

    public function testLeadingZerosAreKept(): void
    {
        self::assertSame('0123456789', (string) Nip::from('0123456789'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'empty' => [''];
        yield 'nine digits' => ['123456321'];
        yield 'eleven digits' => ['12345632181'];
        yield 'letter' => ['123456321A'];
        yield 'vat prefix' => ['PL1234563218'];
        yield 'dot' => ['123.456.32.18'];
        yield 'trailing newline' => ["1234563218\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('NIP has an invalid format.', '/') . '\z/');

        Nip::from($value);
    }
}
