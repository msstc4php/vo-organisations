<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Remainder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Remainder::class)]
final class RemainderTest extends TestCase
{
    public function testRemainderBeyondIntegerRange(): void
    {
        self::assertSame(3, Remainder::of('98765432109876543210', 7));
    }

    public function testLeadingZerosAreHarmless(): void
    {
        self::assertSame(5, Remainder::of('000000005', 11));
        self::assertSame(0, Remainder::of('0', 11));
    }

    /**
     * @return iterable<string, array{numeric-string}>
     */
    public static function malformed(): iterable
    {
        yield 'sign' => ['-12'];
        yield 'decimal' => ['1.5'];
        yield 'exponent' => ['1e3'];
        yield 'trailing newline' => ["12\n"];
    }

    /**
     * @param numeric-string $digits
     */
    #[DataProvider('malformed')]
    public function testMalformedInputThrows(string $digits): void
    {
        $this->expectException(LogicException::class);
        Remainder::of($digits, 11);
    }
}
