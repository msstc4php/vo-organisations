<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\RegistrationNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Remainder;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Ogrn::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(RegistrationNumberCheckDigit::class)]
#[UsesClass(Remainder::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class OgrnTest extends TestCase
{
    public function testSberbankOgrn(): void
    {
        $ogrn = Ogrn::from('1 027 700 132 195');

        self::assertSame('1027700132195', (string) $ogrn);
        self::assertSame('77', $ogrn->regionCode());
        self::assertSame('02', $ogrn->registrationYearDigits());
    }

    public function testRemainderTenGivesZero(): void
    {
        self::assertSame('1027700132130', (string) Ogrn::from('1027700132130'));
    }

    public function testFirstDigitFiveIsAccepted(): void
    {
        self::assertSame('5000000000006', (string) Ogrn::fromParts('500000000000'));
        self::assertSame('5000000000006', (string) Ogrn::from('5000000000006'));
    }

    public function testFromPartsComputesTheCheckDigit(): void
    {
        self::assertSame('1027700132195', (string) Ogrn::fromParts('102770013219'));
        self::assertSame('1027700132130', (string) Ogrn::fromParts('102770013213'));
    }

    public function testAWrongCheckIsRefused(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRN has a wrong check digit.', '/') . '\z/');

        Ogrn::from('1027700132196');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'first digit 2' => ['2027700132195'];
        yield 'first digit 3' => ['3027700132195'];
        yield 'first digit 0' => ['0027700132195'];
        yield 'twelve digits' => ['102770013219'];
        yield 'fourteen digits' => ['10277001321950'];
        yield 'letter' => ['102770013219X'];
        yield 'empty' => [''];
        yield 'trailing newline' => ["1027700132195\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRN has an invalid format.', '/') . '\z/');

        Ogrn::from($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function badBodies(): iterable
    {
        yield 'first digit 2' => ['202770013219'];
        yield 'first digit 0' => ['002770013219'];
        yield 'eleven digits' => ['10277001321'];
        yield 'thirteen digits' => ['1027700132195'];
        yield 'letter' => ['10277001321X'];
        yield 'trailing newline' => ["102770013219\n"];
        yield 'empty' => [''];
    }

    #[DataProvider('badBodies')]
    public function testFromPartsRefusesAMalformedBody(string $body): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRN has an invalid format.', '/') . '\z/');

        Ogrn::fromParts($body);
    }
}
