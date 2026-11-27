<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\FR;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\FR\Siren;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Siren::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class SirenTest extends TestCase
{
    public function testThePrintFormAndTheCompactFormAreTheSameValue(): void
    {
        $siren = Siren::from('732 829 320');

        self::assertSame('732829320', (string) $siren);
        self::assertSame('732 829 320', $siren->formatted());
        self::assertTrue($siren->equals(Siren::from($siren->formatted())));
    }

    public function testAnyFinalDigitIsAccepted(): void
    {
        self::assertSame('732829321', (string) Siren::from('732829321'));
    }

    public function testLeadingZerosAreKept(): void
    {
        self::assertSame('000000019', (string) Siren::from('000000019'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'eight digits' => ['73282932'];
        yield 'ten digits' => ['7328293200'];
        yield 'letter' => ['73282932A'];
        yield 'dot separator' => ['732.829.320'];
        yield 'trailing newline' => ["732829320\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('SIREN has an invalid format.', '/') . '\z/');

        Siren::from($value);
    }
}
