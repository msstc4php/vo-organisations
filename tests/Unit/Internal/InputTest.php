<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Input::class)]
final class InputTest extends TestCase
{
    public function testCompactDropsSpacesAndTheGivenSeparators(): void
    {
        self::assertSame('12ABC34501DE35', Input::compact(' 12.abc.345/01de-35 ', './-'));
    }

    public function testCompactKeepsOtherCharactersForTheShapeCheck(): void
    {
        self::assertSame('12_3', Input::compact('12_3', '-'));
    }

    public function testCompactDoesNotUppercaseNonAscii(): void
    {
        self::assertSame('ñ', Input::compact('ñ', ''));
    }

    public function testCompactWithoutSeparatorsDropsOnlySpaces(): void
    {
        self::assertSame('12-3', Input::compact('1 2-3', ''));
    }
}
