<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\ItalianCheckDigit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ItalianCheckDigit::class)]
final class ItalianCheckDigitTest extends TestCase
{
    public function testComputesTheCheckOfASamplePartitaIva(): void
    {
        self::assertSame('7', ItalianCheckDigit::compute('0074311015'));
        self::assertTrue(ItalianCheckDigit::isValid('00743110157'));
    }

    public function testDoubledDigitsAboveNineAreReduced(): void
    {
        self::assertSame('0', ItalianCheckDigit::compute('0000000000'));
        self::assertSame('1', ItalianCheckDigit::compute('0000000009'));
        self::assertSame('8', ItalianCheckDigit::compute('0000000001'));
        self::assertSame('9', ItalianCheckDigit::compute('0000000010'));
    }

    public function testWrongCheckIsInvalid(): void
    {
        self::assertFalse(ItalianCheckDigit::isValid('00743110158'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['0074311015'];
        yield 'long' => ['007431101570'];
        yield 'letter' => ['0074311015X'];
        yield 'trailing newline' => ["0074311015\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedValueIsInvalid(string $value): void
    {
        self::assertFalse(ItalianCheckDigit::isValid($value));
    }

    #[DataProvider('malformedBodies')]
    public function testMalformedBodyThrows(string $body): void
    {
        $this->expectException(LogicException::class);
        ItalianCheckDigit::compute($body);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['007431101'];
        yield 'long' => ['00743110157'];
        yield 'letter' => ['007431101X'];
        yield 'trailing newline' => ["007431101\n"];
    }
}
