<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\GB;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\GB\CompanyNumber;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CompanyNumber::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class CompanyNumberTest extends TestCase
{
    public function testLeadingZerosAreKeptAndThereIsNoPrefix(): void
    {
        $number = CompanyNumber::from('00445790');

        self::assertSame('00445790', (string) $number);
        self::assertNull($number->prefix());
    }

    public function testLowerCaseAndSpacesGiveTheCompactValueWithItsPrefix(): void
    {
        $number = CompanyNumber::from('sc 123456');

        self::assertSame('SC123456', (string) $number);
        self::assertSame('SC', $number->prefix());
    }

    public function testThePrefixIsTheFirstTwoCharactersWhenTheNumberStartsWithALetter(): void
    {
        self::assertSame('R0', CompanyNumber::from('R0123456')->prefix());
        self::assertSame('SC', CompanyNumber::from('SC123456')->prefix());
        self::assertSame('IP', CompanyNumber::from('IP12345R')->prefix());
        self::assertNull(CompanyNumber::from('01234567')->prefix());
    }

    public function testLetterSuffixedAndOtherLayoutsAreAccepted(): void
    {
        $suffixed = CompanyNumber::from('IP12345R');
        $provident = CompanyNumber::from('sp001234');

        self::assertSame('IP12345R', (string) $suffixed);
        self::assertSame('IP', $suffixed->prefix());
        self::assertSame('SP001234', (string) $provident);
        self::assertSame('SP', $provident->prefix());
    }

    public function testAPrefixOutsideTheOldListIsDecodedNotRefused(): void
    {
        self::assertSame('QQ', CompanyNumber::from('QQ123456')->prefix());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'six digits' => ['445790'];
        yield 'seven digits' => ['0445790'];
        yield 'nine digits' => ['004457900'];
        yield 'seven characters' => ['R123456'];
        yield 'separator' => ['SC-123456'];
        yield 'trailing newline' => ["00445790\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('UK company number has an invalid format.', '/') . '\z/');

        CompanyNumber::from($value);
    }
}
