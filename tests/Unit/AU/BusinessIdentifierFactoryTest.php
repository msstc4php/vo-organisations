<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\AU;

use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use MSSTC4PHP\ValueObject\Organisations\AU\BusinessIdentifierFactory;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AbnCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\AcnCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BusinessIdentifierFactory::class)]
#[UsesClass(Abn::class)]
#[UsesClass(Acn::class)]
#[UsesClass(AbnCheckDigits::class)]
#[UsesClass(AcnCheckDigit::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(WeightedSum::class)]
final class BusinessIdentifierFactoryTest extends TestCase
{
    public function testElevenDigitsGiveAnAbn(): void
    {
        $abn = BusinessIdentifierFactory::fromString('51 824 753 556');

        self::assertInstanceOf(Abn::class, $abn);
        self::assertSame('51824753556', (string) $abn);
    }

    public function testNineDigitsGiveAnAcn(): void
    {
        $acn = BusinessIdentifierFactory::fromString('000000019');

        self::assertInstanceOf(Acn::class, $acn);
        self::assertSame('000000019', (string) $acn);
    }

    public function testASeparatedNineDigitValueIsMeasuredAfterCompacting(): void
    {
        self::assertInstanceOf(Acn::class, BusinessIdentifierFactory::fromString('000 000 019'));
    }

    public function testANineDigitValueWithAWrongAcnCheckIsRefused(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ACN has a wrong check digit.', '/') . '\z/');

        BusinessIdentifierFactory::fromString('000000018');
    }

    public function testAnotherLengthIsRefusedWithTheFixedMessage(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Australian business identifier has an invalid format.', '/') . '\z/');

        BusinessIdentifierFactory::fromString('123');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unfittingLengths(): iterable
    {
        yield 'ten digits' => ['5182475355'];
        yield 'twelve digits' => ['518247535560'];
    }

    #[DataProvider('unfittingLengths')]
    public function testATenOrTwelveDigitValueGetsTheSameFixedMessage(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Australian business identifier has an invalid format.', '/') . '\z/');

        BusinessIdentifierFactory::fromString($value);
    }

    public function testTryFromStringReturnsNullWhenNothingFits(): void
    {
        self::assertNull(BusinessIdentifierFactory::tryFromString('123'));
        self::assertNull(BusinessIdentifierFactory::tryFromString('000000018'));
        self::assertNull(BusinessIdentifierFactory::tryFromString('51824753557'));
    }

    public function testTryFromStringReturnsTheMatch(): void
    {
        self::assertInstanceOf(Abn::class, BusinessIdentifierFactory::tryFromString('51824753556'));
        self::assertInstanceOf(Acn::class, BusinessIdentifierFactory::tryFromString('000000019'));
    }
}
