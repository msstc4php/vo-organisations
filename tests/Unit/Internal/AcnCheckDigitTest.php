<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AcnCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AcnCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
final class AcnCheckDigitTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function official(): iterable
    {
        yield 'ASIC 004 085 616' => ['00408561', '6'];
        yield 'ASIC 000 000 019' => ['00000001', '9'];
        yield 'ASIC 000 250 000' => ['00025000', '0'];
        yield 'ASIC 000 500 005' => ['00050000', '5'];
        yield 'ASIC 001 749 999' => ['00174999', '9'];
        yield 'ASIC 005 999 977' => ['00599997', '7'];
        yield 'ASIC 010 749 961' => ['01074996', '1'];
    }

    #[DataProvider('official')]
    public function testComputesTheOfficialExamples(string $body, string $check): void
    {
        self::assertSame($check, AcnCheckDigit::compute($body));
        self::assertTrue(AcnCheckDigit::isValid($body . $check));
    }

    public function testComplementOfZeroSumIsZero(): void
    {
        self::assertSame('0', AcnCheckDigit::compute('00000000'));
    }

    public function testWrongCheckIsInvalid(): void
    {
        self::assertFalse(AcnCheckDigit::isValid('004085617'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['00408561'];
        yield 'long' => ['0040856160'];
        yield 'letter' => ['00408561X'];
        yield 'trailing newline' => ["00408561\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(AcnCheckDigit::isValid($value));
    }

    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body): void
    {
        $this->expectException(LogicException::class);
        AcnCheckDigit::compute($body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['0040856'];
        yield 'long' => ['004085616'];
        yield 'letter' => ['0040856X'];
        yield 'trailing newline' => ["0040856\n"];
    }
}
