<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\Organisations\Internal\UkVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(UkVatCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
final class UkVatCheckDigitTest extends TestCase
{
    /**
     * @return iterable<string, array{string, bool|null}>
     */
    public static function bodies(): iterable
    {
        yield 'BMF sample, MOD97' => ['434031494', true];
        yield 'MOD9755 only' => ['979948269', true];
        yield 'branch on its first nine digits' => ['434031494999', true];
        yield 'branch, wrong' => ['434031495999', false];
        yield 'formula-valid inside an excluded range is still reported true' => ['050000062', true];
        yield 'wrong' => ['434031495', false];
        yield 'government department' => ['GD001', null];
        yield 'health authority' => ['HA599', null];
        yield 'ten digits' => ['4340314940', false];
        yield 'eight digits' => ['43403149', false];
        yield 'trailing newline' => ["434031494\n", false];
    }

    #[DataProvider('bodies')]
    public function testReport(string $body, ?bool $expected): void
    {
        self::assertSame($expected, UkVatCheckDigit::report($body));
    }
}
