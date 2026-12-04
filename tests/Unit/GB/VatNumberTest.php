<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\GB;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\GB\VatNumber;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\UkVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(VatNumber::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(UkVatCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
final class VatNumberTest extends TestCase
{
    public function testThePrefixAndSpacesAreDropped(): void
    {
        $vat = VatNumber::from('GB 123 4567 89');

        self::assertSame('123456789', (string) $vat);
        self::assertTrue($vat->equals(VatNumber::from('123456789')));
        self::assertFalse($vat->isBranchTraderNumber());
        self::assertFalse($vat->isGovernmentDepartment());
        self::assertFalse($vat->isHealthAuthority());
    }

    public function testABranchTrader(): void
    {
        $vat = VatNumber::from('gb123456789001');

        self::assertSame('123456789001', (string) $vat);
        self::assertTrue($vat->isBranchTraderNumber());
        self::assertFalse($vat->isGovernmentDepartment());
    }

    public function testAGovernmentDepartment(): void
    {
        $vat = VatNumber::from('GD001');

        self::assertSame('GD001', (string) $vat);
        self::assertTrue($vat->isGovernmentDepartment());
        self::assertFalse($vat->isHealthAuthority());
        self::assertFalse($vat->isBranchTraderNumber());
    }

    public function testTheBmfSampleReportsAValidCheck(): void
    {
        self::assertTrue(VatNumber::from('GB434031494')->hasValidCheckDigit());
        self::assertTrue(VatNumber::from('434 0314 94 001')->hasValidCheckDigit());
    }

    public function testAWrongCheckIsReportedNotRefused(): void
    {
        self::assertFalse(VatNumber::from('434031495')->hasValidCheckDigit());
        self::assertFalse(VatNumber::from('434031495001')->hasValidCheckDigit());
    }

    public function testGovernmentAndHealthFormsHaveNoCheck(): void
    {
        self::assertNull(VatNumber::from('GD001')->hasValidCheckDigit());
        self::assertNull(VatNumber::from('HA599')->hasValidCheckDigit());
    }

    public function testAHealthAuthority(): void
    {
        $vat = VatNumber::from('GBHA599');

        self::assertSame('HA599', (string) $vat);
        self::assertTrue($vat->isHealthAuthority());
        self::assertFalse($vat->isGovernmentDepartment());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'prefix only' => ['GB'];
        yield 'northern ireland' => ['XI123456789'];
        yield 'eight digits' => ['12345678'];
        yield 'ten digits' => ['1234567890'];
        yield 'eleven digits' => ['12345678901'];
        yield 'thirteen digits' => ['1234567890123'];
        yield 'government department too short' => ['GD01'];
        yield 'health authority too long' => ['HA0001'];
        yield 'letters in the body' => ['12345678A'];
        yield 'doubled prefix' => ['GBGB123456789'];
        yield 'trailing newline' => ["123456789\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('UK VAT number has an invalid format.', '/') . '\z/');

        VatNumber::from($value);
    }
}
