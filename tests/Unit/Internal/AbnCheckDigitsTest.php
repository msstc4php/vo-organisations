<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AbnCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AbnCheckDigits::class)]
#[UsesClass(WeightedSum::class)]
final class AbnCheckDigitsTest extends TestCase
{
    public function testComputesTheOfficialExample(): void
    {
        self::assertSame('51', AbnCheckDigits::compute('824753556'));
    }

    public function testComputeKeepsTheLowestAndHighestCheck(): void
    {
        self::assertSame('10', AbnCheckDigits::compute('000000000'));
        self::assertSame('80', AbnCheckDigits::compute('000000001'));
        self::assertSame('98', AbnCheckDigits::compute('000030003'));
    }

    public function testOfficialExampleIsValid(): void
    {
        self::assertTrue(AbnCheckDigits::isValid('51824753556'));
    }

    public function testTheLowestAndHighestCheckAreValid(): void
    {
        self::assertTrue(AbnCheckDigits::isValid('10000000000'));
        self::assertTrue(AbnCheckDigits::isValid('99000000000'));
    }

    public function testWrongCheckIsInvalid(): void
    {
        self::assertFalse(AbnCheckDigits::isValid('51824753557'));
        self::assertFalse(AbnCheckDigits::isValid('52824753556'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['824753556'];
        yield 'long' => ['518247535560'];
        yield 'letter' => ['5182475355X'];
        yield 'trailing newline' => ["5182475355\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(AbnCheckDigits::isValid($value));
    }

    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body): void
    {
        $this->expectException(LogicException::class);
        AbnCheckDigits::compute($body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['82475355'];
        yield 'long' => ['8247535560'];
        yield 'letter' => ['82475355X'];
        yield 'trailing newline' => ["82475355\n"];
    }
}
