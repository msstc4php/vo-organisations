<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use LogicException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Slice::class)]
final class SliceTest extends TestCase
{
    public function testItReturnsTheRequestedPart(): void
    {
        self::assertSame('bc', Slice::of('abcd', 1, 2));
    }

    public function testAnEmptySliceIsALogicError(): void
    {
        $this->expectException(LogicException::class);

        Slice::of('abc', 3, 2);
    }
}
