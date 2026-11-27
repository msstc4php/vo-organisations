<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(WeightedSum::class)]
final class WeightedSumTest extends TestCase
{
    public function testDigitsCountTheirValueLeftAligned(): void
    {
        self::assertSame(3 + 2 * 2 + 3, WeightedSum::of('123', [3, 2, 1]));
    }

    public function testLettersCountAsAsciiMinus48(): void
    {
        self::assertSame(17, WeightedSum::of('A', [1]));
        self::assertSame(42 * 2, WeightedSum::of('Z', [2]));
    }

    /**
     * @return iterable<string, array{string, list<positive-int>}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => ['', [1]];
        yield 'lowercase' => ['a', [1]];
        yield 'between digit and letter' => [':', [1]];
        yield 'fewer weights' => ['12', [1]];
        yield 'more weights' => ['1', [1, 2]];
        yield 'trailing newline' => ["1\n", [1, 1]];
    }

    /**
     * @param list<positive-int> $weights
     */
    #[DataProvider('malformed')]
    public function testMalformedInputThrows(string $chars, array $weights): void
    {
        $this->expectException(LogicException::class);
        WeightedSum::of($chars, $weights);
    }
}
