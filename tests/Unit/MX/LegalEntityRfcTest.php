<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\MX;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(LegalEntityRfc::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class LegalEntityRfcTest extends TestCase
{
    public function testLowercaseEnyeIsUppercasedAndFitsMaxLengthInCharacters(): void
    {
        $rfc = LegalEntityRfc::from('ñab010101ab1');

        self::assertSame('ÑAB010101AB1', (string) $rfc);
        self::assertSame(13, \strlen((string) $rfc));
        self::assertSame(LegalEntityRfc::MAX_LENGTH, \mb_strlen((string) $rfc));
        self::assertSame('010101', $rfc->incorporationDateDigits());
    }

    public function testSeparatorsAreDroppedAndAmpersandAccepted(): void
    {
        $rfc = LegalEntityRfc::from('a&b-010101-abA');

        self::assertSame('A&B010101ABA', (string) $rfc);
        self::assertSame('010101', $rfc->incorporationDateDigits());
    }

    public function testTheLastCharacterMayBeADigitOrA(): void
    {
        self::assertSame('ABC991231ZZ9', (string) LegalEntityRfc::from('ABC991231ZZ9'));
        self::assertSame('ABC991231ZZA', (string) LegalEntityRfc::from('ABC991231ZZA'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'person RFC of thirteen characters' => ['ABCD010101AB1'];
        yield 'eleven characters' => ['ABC010101AB'];
        yield 'month 00' => ['ABC010001AB1'];
        yield 'month 13' => ['ABC011301AB1'];
        yield 'day 00' => ['ABC010100AB1'];
        yield 'day 32' => ['ABC010132AB1'];
        yield 'last character B' => ['ABC010101ABB'];
        yield 'digit among letters' => ['AB1010101AB1'];
        yield 'other accented letter' => ['ÁBC010101AB1'];
        yield 'dot' => ['ABC.010101AB1'];
        yield 'trailing newline' => ["ABC010101AB1\n"];
        yield 'invalid UTF-8' => ["ABC010101AB\xC3"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('legal-entity RFC has an invalid format.', '/') . '\z/');

        LegalEntityRfc::from($value);
    }
}
