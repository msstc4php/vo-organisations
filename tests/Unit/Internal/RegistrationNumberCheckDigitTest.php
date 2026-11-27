<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\RegistrationNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Remainder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegistrationNumberCheckDigit::class)]
#[UsesClass(Remainder::class)]
final class RegistrationNumberCheckDigitTest extends TestCase
{
    public function testModulus11(): void
    {
        self::assertSame('5', RegistrationNumberCheckDigit::compute('102770013219', 11));
        self::assertSame('0', RegistrationNumberCheckDigit::compute('102770013213', 11));
        self::assertTrue(RegistrationNumberCheckDigit::isValid('1027700132195', 11));
        self::assertFalse(RegistrationNumberCheckDigit::isValid('1027700132196', 11));
    }

    public function testModulus13(): void
    {
        self::assertSame('0', RegistrationNumberCheckDigit::compute('30450011600018', 13));
        self::assertSame('7', RegistrationNumberCheckDigit::compute('30450011600015', 13));
        self::assertTrue(RegistrationNumberCheckDigit::isValid('304500116000157', 13));
        self::assertFalse(RegistrationNumberCheckDigit::isValid('304500116000158', 13));
    }

    public function testModulus13RemaindersAboveNineGiveTheirLastDigit(): void
    {
        self::assertSame('1', RegistrationNumberCheckDigit::compute('30450011600006', 13));
        self::assertSame('2', RegistrationNumberCheckDigit::compute('30450011600007', 13));
        self::assertTrue(RegistrationNumberCheckDigit::isValid('304500116000061', 13));
        self::assertTrue(RegistrationNumberCheckDigit::isValid('304500116000072', 13));
        self::assertFalse(RegistrationNumberCheckDigit::isValid('304500116000062', 13));
    }

    /**
     * @return iterable<string, array{string, 11|13}>
     */
    public static function malformed(): iterable
    {
        yield 'empty 11' => ['', 11];
        yield 'short 11' => ['102770013219', 11];
        yield 'long 11' => ['10277001321950', 11];
        yield 'letter 11' => ['102770013219X', 11];
        yield 'fifteen digits under 11' => ['304500116000157', 11];
        yield 'thirteen digits under 13' => ['1027700132195', 13];
        yield 'empty 13' => ['', 13];
        yield 'exponent 13' => ['30450011600015E', 13];
        yield 'trailing newline 11' => ["102770013219\n", 11];
    }

    /**
     * @param 11|13 $modulus
     */
    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value, int $modulus): void
    {
        self::assertFalse(RegistrationNumberCheckDigit::isValid($value, $modulus));
    }

    /**
     * @return iterable<string, array{string, 11|13}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => ['', 11];
        yield 'short 11' => ['10277001321', 11];
        yield 'long 11' => ['1027700132195', 11];
        yield 'letter 11' => ['10277001321X', 11];
        yield 'short 13' => ['3045001160001', 13];
        yield 'long 13' => ['304500116000157', 13];
        yield 'exponent 13' => ['1e0000000000000', 13];
        yield 'number-like 13' => ['3045001160001.', 13];
        yield 'trailing newline 11' => ["10277001321\n", 11];
    }

    /**
     * @param 11|13 $modulus
     */
    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body, int $modulus): void
    {
        $this->expectException(LogicException::class);
        RegistrationNumberCheckDigit::compute($body, $modulus);
    }
}
