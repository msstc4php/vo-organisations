<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\PL;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\PL\Regon;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Regon::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class RegonTest extends TestCase
{
    public function testNineDigitsAreNotALocalUnit(): void
    {
        $regon = Regon::from('123 456 785');

        self::assertSame('123456785', (string) $regon);
        self::assertFalse($regon->isLocalUnit());
        self::assertNull($regon->parentRegon());
    }

    public function testFourteenDigitsAreALocalUnitWithAParent(): void
    {
        $regon = Regon::from('12345678512347');

        self::assertTrue($regon->isLocalUnit());
        self::assertTrue($regon->parentRegon()?->equals(Regon::from('123456785')));
    }

    public function testLeadingZerosAreKept(): void
    {
        self::assertSame('000000001', (string) Regon::from('000000001'));
        self::assertSame('00000000100002', (string) Regon::from('00000000100002'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'empty' => [''];
        yield 'eight digits' => ['12345678'];
        yield 'ten digits' => ['1234567851'];
        yield 'thirteen digits' => ['1234567851234'];
        yield 'fifteen digits' => ['123456785123471'];
        yield 'letter' => ['12345678A'];
        yield 'trailing newline' => ["123456785\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('REGON has an invalid format.', '/') . '\z/');

        Regon::from($value);
    }
}
