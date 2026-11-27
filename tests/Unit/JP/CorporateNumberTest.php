<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\JP;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\CorporateNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\JP\CorporateNumber;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CorporateNumber::class)]
#[UsesClass(CorporateNumberCheckDigit::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class CorporateNumberTest extends TestCase
{
    public function testSeparatorsAreDroppedAndTheBaseDecoded(): void
    {
        $number = CorporateNumber::from('7-0000-1205-0002');

        self::assertSame('7000012050002', (string) $number);
        self::assertSame('000012050002', $number->baseNumber());
    }

    public function testFromPartsComputesTheCheckDigit(): void
    {
        self::assertSame('9100000000007', (string) CorporateNumber::fromParts('100000000007'));
    }

    public function testAWrongCheckIsRefused(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Japanese corporate number has a wrong check digit.', '/') . '\z/');

        CorporateNumber::from('8000012050002');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'short' => ['700001205000'];
        yield 'long' => ['70000120500020'];
        yield 'letter' => ['700001205000X'];
        yield 'issuer prefix' => ['T7000012050002'];
        yield 'dot' => ['7.000012050002'];
        yield 'trailing newline' => ["7000012050002\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Japanese corporate number has an invalid format.', '/') . '\z/');

        CorporateNumber::from($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBases(): iterable
    {
        yield 'empty' => [''];
        yield 'eleven digits' => ['10000000000'];
        yield 'thirteen digits' => ['1000000000070'];
        yield 'letter' => ['10000000000X'];
        yield 'trailing newline' => ["100000000007\n"];
    }

    #[DataProvider('malformedBases')]
    public function testFromPartsRefusesAMalformedBase(string $base): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Japanese corporate number has an invalid format.', '/') . '\z/');

        CorporateNumber::fromParts($base);
    }
}
