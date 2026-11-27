<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\UidCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(UidCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
final class UidCheckDigitTest extends TestCase
{
    public function testOfficialExample(): void
    {
        self::assertSame('1', UidCheckDigit::compute('10932255'));
        self::assertTrue(UidCheckDigit::isValid('109322551'));
    }

    public function testZeroRemainderGivesZero(): void
    {
        self::assertSame('0', UidCheckDigit::compute('10000007'));
    }

    public function testCheckOfTenIsNeverIssued(): void
    {
        self::assertNull(UidCheckDigit::compute('10000016'));
        self::assertFalse(UidCheckDigit::isValid('100000160'));
        self::assertFalse(UidCheckDigit::isValid('100000161'));
    }

    public function testWrongCheckIsInvalid(): void
    {
        self::assertFalse(UidCheckDigit::isValid('109322552'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['10932255'];
        yield 'long' => ['1093225510'];
        yield 'letter' => ['10932255X'];
        yield 'trailing newline' => ["10932255\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(UidCheckDigit::isValid($value));
    }

    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body): void
    {
        $this->expectException(LogicException::class);
        UidCheckDigit::compute($body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['1093225'];
        yield 'long' => ['109322551'];
        yield 'letter' => ['1093225X'];
        yield 'trailing newline' => ["1093225\n"];
    }
}
