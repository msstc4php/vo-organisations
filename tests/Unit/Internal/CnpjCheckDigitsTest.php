<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\CnpjCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CnpjCheckDigits::class)]
#[UsesClass(WeightedSum::class)]
final class CnpjCheckDigitsTest extends TestCase
{
    public function testAlphanumericOfficialExample(): void
    {
        self::assertSame('35', CnpjCheckDigits::compute('12ABC34501DE'));
        self::assertTrue(CnpjCheckDigits::isValid('12ABC34501DE35'));
    }

    public function testAdeOfficialExample(): void
    {
        self::assertSame('28', CnpjCheckDigits::compute('187812030001'));
    }

    public function testNumericExample(): void
    {
        self::assertSame('81', CnpjCheckDigits::compute('112223330001'));
        self::assertTrue(CnpjCheckDigits::isValid('11222333000181'));
    }

    public function testRemainderOneGivesZeroAndRemainderZeroGivesZero(): void
    {
        self::assertSame('09', CnpjCheckDigits::compute('112223330000'));
        self::assertSame('00', CnpjCheckDigits::compute('000000000000'));
    }

    public function testWrongCheckIsInvalid(): void
    {
        self::assertFalse(CnpjCheckDigits::isValid('12ABC34501DE36'));
        self::assertFalse(CnpjCheckDigits::isValid('12ABC34501DE45'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['12ABC34501DE3'];
        yield 'long' => ['12ABC34501DE355'];
        yield 'letter in check' => ['12ABC34501DE3A'];
        yield 'lowercase' => ['12abc34501de35'];
        yield 'trailing newline' => ["12ABC34501DE3\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(CnpjCheckDigits::isValid($value));
    }

    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body): void
    {
        $this->expectException(LogicException::class);
        CnpjCheckDigits::compute($body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['12ABC34501D'];
        yield 'long' => ['12ABC34501DEF'];
        yield 'lowercase' => ['12abc34501de'];
        yield 'symbol' => ['12ABC34501D-'];
        yield 'trailing newline' => ["12ABC34501D\n"];
    }
}
