<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\AU;

use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\AcnCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Acn::class)]
#[UsesClass(AcnCheckDigit::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
#[UsesClass(WeightedSum::class)]
final class AcnTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function officialExamples(): iterable
    {
        yield 'leading zeros' => ['000 000 019'];
        yield 'second' => ['000 250 000'];
        yield 'third' => ['000 500 005'];
        yield 'fourth' => ['001 749 999'];
        yield 'fifth' => ['005 999 977'];
        yield 'sixth' => ['010 749 961'];
        yield 'worked example' => ['004 085 616'];
    }

    #[DataProvider('officialExamples')]
    public function testTheOfficialExamplesAreStoredCompactAndFormattedBack(string $printed): void
    {
        $acn = Acn::from($printed);

        self::assertSame(\str_replace(' ', '', $printed), (string) $acn);
        self::assertSame($printed, $acn->formatted());
    }

    #[DataProvider('officialExamples')]
    public function testFromPartsComputesTheCheckDigit(string $printed): void
    {
        $compact = \str_replace(' ', '', $printed);

        self::assertTrue(Acn::fromParts(\substr($compact, 0, 8))->equals(Acn::from($compact)));
    }

    public function testAWrongCheckIsRefusedWithTheFixedMessage(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ACN has a wrong check digit.', '/') . '\z/');

        Acn::from('000000018');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'eight digits' => ['00000019'];
        yield 'ten digits' => ['0000000190'];
        yield 'letter' => ['00000001X'];
        yield 'hyphens' => ['000-000-019'];
        yield 'trailing newline' => ["000000019\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ACN has an invalid format.', '/') . '\z/');

        Acn::from($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'empty' => [''];
        yield 'seven digits' => ['0000001'];
        yield 'nine digits' => ['000000019'];
        yield 'letter' => ['0000000X'];
        yield 'trailing newline' => ["0000000\n"];
    }

    #[DataProvider('malformedBodies')]
    public function testFromPartsRefusesAMalformedBody(string $body): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('ACN has an invalid format.', '/') . '\z/');

        Acn::fromParts($body);
    }
}
