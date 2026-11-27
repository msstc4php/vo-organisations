<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\IN;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\IN\Gstin;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Gstin::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class GstinTest extends TestCase
{
    public function testLowercaseInputIsStoredUppercaseAndDecoded(): void
    {
        $gstin = Gstin::from('27aapfu0939f1zv');

        self::assertSame('27AAPFU0939F1ZV', (string) $gstin);
        self::assertSame('27', $gstin->stateCode());
        self::assertSame('AAPFU0939F', $gstin->pan());
        self::assertSame('1Z', $gstin->entityCode());
    }

    public function testSpacesAreDropped(): void
    {
        self::assertSame('27AAPFU0939F1ZV', (string) Gstin::from('27 AAPFU0939F 1ZV'));
    }

    public function testTheCheckAndTheFixedZAreNotEnforced(): void
    {
        self::assertSame('27AAPFU0939F1AX', (string) Gstin::from('27AAPFU0939F1AX'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['27AAPFU0939F1Z'];
        yield 'long' => ['27AAPFU0939F1ZVX'];
        yield 'letter in state code' => ['X7AAPFU0939F1ZV'];
        yield 'separator' => ['27-AAPFU0939F1ZV'];
        yield 'symbol' => ['27AAPFU0939F1Z&'];
        yield 'trailing newline' => ["27AAPFU0939F1ZV\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('GSTIN has an invalid format.', '/') . '\z/');

        Gstin::from($value);
    }
}
