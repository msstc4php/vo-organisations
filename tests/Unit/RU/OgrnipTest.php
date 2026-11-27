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
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Ogrnip::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(RegistrationNumberCheckDigit::class)]
#[UsesClass(Remainder::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class OgrnipTest extends TestCase
{
    public function testValidOgrnip(): void
    {
        $ogrnip = Ogrnip::from('304 500 116 000 157');

        self::assertSame('304500116000157', (string) $ogrnip);
        self::assertSame('50', $ogrnip->regionCode());
        self::assertSame('04', $ogrnip->registrationYearDigits());
    }

    public function testRemainderTenGivesZero(): void
    {
        self::assertSame('304500116000180', (string) Ogrnip::from('304500116000180'));
    }

    public function testFromPartsComputesTheCheckDigit(): void
    {
        self::assertSame('304500116000157', (string) Ogrnip::fromParts('30450011600015'));
        self::assertSame('304500116000180', (string) Ogrnip::fromParts('30450011600018'));
        self::assertSame('304500116000061', (string) Ogrnip::fromParts('30450011600006'));
    }

    public function testAWrongCheckIsRefused(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRNIP has a wrong check digit.', '/') . '\z/');

        Ogrnip::from('304500116000158');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'first digit 1' => ['104500116000157'];
        yield 'first digit 4' => ['404500116000157'];
        yield 'thirteen digits' => ['3045001160001'];
        yield 'sixteen digits' => ['3045001160001570'];
        yield 'letter' => ['30450011600015X'];
        yield 'empty' => [''];
        yield 'trailing newline' => ["304500116000157\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRNIP has an invalid format.', '/') . '\z/');

        Ogrnip::from($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function badBodies(): iterable
    {
        yield 'first digit 1' => ['10450011600015'];
        yield 'thirteen digits' => ['3045001160001'];
        yield 'fifteen digits' => ['304500116000157'];
        yield 'letter' => ['3045001160001X'];
        yield 'trailing newline' => ["30450011600015\n"];
    }

    #[DataProvider('badBodies')]
    public function testFromPartsRefusesAMalformedBody(string $body): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRNIP has an invalid format.', '/') . '\z/');

        Ogrnip::fromParts($body);
    }
}
