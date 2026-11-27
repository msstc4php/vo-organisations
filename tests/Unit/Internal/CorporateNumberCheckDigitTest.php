<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\CorporateNumberCheckDigit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(CorporateNumberCheckDigit::class)]
final class CorporateNumberCheckDigitTest extends TestCase
{
    public function testOfficialExampleOfTheTaxAgency(): void
    {
        self::assertSame('7', CorporateNumberCheckDigit::compute('000012050002'));
        self::assertTrue(CorporateNumberCheckDigit::isValid('7000012050002'));
    }

    public function testZeroRemainderGivesNine(): void
    {
        self::assertSame('9', CorporateNumberCheckDigit::compute('100000000007'));
    }

    public function testWrongCheckIsInvalid(): void
    {
        self::assertFalse(CorporateNumberCheckDigit::isValid('8000012050002'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['700001205000'];
        yield 'long' => ['70000120500020'];
        yield 'letter' => ['700001205000X'];
        yield 'trailing newline' => ["700001205000\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(CorporateNumberCheckDigit::isValid($value));
    }

    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body): void
    {
        $this->expectException(LogicException::class);
        CorporateNumberCheckDigit::compute($body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['00001205000'];
        yield 'long' => ['0000120500020'];
        yield 'letter' => ['00001205000X'];
        yield 'trailing newline' => ["00001205000\n"];
    }
}
