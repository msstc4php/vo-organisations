<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Kpp::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class KppTest extends TestCase
{
    public function testSpacedInputIsCompacted(): void
    {
        $kpp = Kpp::from('7736 01 001');

        self::assertSame('773601001', (string) $kpp);
        self::assertSame('7736', $kpp->taxOfficeCode());
        self::assertSame('01', $kpp->reasonCode());
    }

    public function testLettersInTheReasonAreAccepted(): void
    {
        $kpp = Kpp::from('7736ab001');

        self::assertSame('7736AB001', (string) $kpp);
        self::assertSame('AB', $kpp->reasonCode());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'empty' => [''];
        yield 'eight characters' => ['77360100'];
        yield 'ten characters' => ['7736010011'];
        yield 'letter in the office code' => ['77A601001'];
        yield 'letter in the serial' => ['773601A01'];
        yield 'hyphen' => ['7736-1001'];
        yield 'trailing newline' => ["773601001\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('KPP has an invalid format.', '/') . '\z/');

        Kpp::from($value);
    }
}
