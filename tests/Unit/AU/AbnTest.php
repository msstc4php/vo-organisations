<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\AU;

use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AbnCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Abn::class)]
#[UsesClass(AbnCheckDigits::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
#[UsesClass(WeightedSum::class)]
final class AbnTest extends TestCase
{
    public function testTheOfficialExampleIsStoredCompactAndFormattedBack(): void
    {
        $abn = Abn::from('51 824 753 556');

        self::assertSame('51824753556', (string) $abn);
        self::assertSame('51 824 753 556', $abn->formatted());
        self::assertSame($abn->formatted(), Abn::from($abn->formatted())->formatted());
    }

    public function testFromPartsComputesTheCheckDigits(): void
    {
        self::assertTrue(Abn::fromParts('824753556')->equals(Abn::from('51824753556')));
    }

    public function testFromPartsGivesCheckTenWhenTheSumIsAMultipleOf89(): void
    {
        self::assertSame('10000000032', (string) Abn::fromParts('000000032'));
    }

    public function testAWrongCheckIsRefusedWithTheFixedMessage(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ABN has a wrong check digit.', '/') . '\z/');

        Abn::from('51824753557');
    }

    public function testAFirstDigitZeroIsRefusedAsAWrongCheckDigit(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ABN has a wrong check digit.', '/') . '\z/');

        Abn::from('04000000005');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'ten digits' => ['5182475355'];
        yield 'twelve digits' => ['518247535560'];
        yield 'letter' => ['5182475355X'];
        yield 'hyphens' => ['51-824-753-556'];
        yield 'trailing newline' => ["51824753556\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ABN has an invalid format.', '/') . '\z/');

        Abn::from($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'eight digits' => ['82475355'];
        yield 'ten digits' => ['8247535560'];
        yield 'letter' => ['82475355X'];
        yield 'trailing newline' => ["82475355\n"];
    }

    #[DataProvider('malformedBodies')]
    public function testFromPartsRefusesAMalformedBody(string $body): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ABN has an invalid format.', '/') . '\z/');

        Abn::fromParts($body);
    }
}
