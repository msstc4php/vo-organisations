<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\CN;

use MSSTC4PHP\ValueObject\Organisations\CN\UnifiedSocialCreditCode;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(UnifiedSocialCreditCode::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class UnifiedSocialCreditCodeTest extends TestCase
{
    public function testInputIsUppercasedAndSpacesAreDropped(): void
    {
        $code = UnifiedSocialCreditCode::from('9135 0100 m000100y43');

        self::assertSame('91350100M000100Y43', (string) $code);
    }

    public function testThePartsAreDecoded(): void
    {
        $code = UnifiedSocialCreditCode::from('91350100m000100y43');

        self::assertSame('9', $code->registrationAuthorityCode());
        self::assertSame('1', $code->organisationTypeCode());
        self::assertSame('350100', $code->administrativeDivisionCode());
        self::assertSame('M000100Y4', $code->organisationCode());
    }

    public function testTheCheckCharacterIsNotEnforced(): void
    {
        self::assertSame('91350100M000100Y44', (string) UnifiedSocialCreditCode::from('91350100M000100Y44'));
    }

    public function testTheRestrictedAlphabetIsNotEnforced(): void
    {
        self::assertSame('91350100M000100YI3', (string) UnifiedSocialCreditCode::from('91350100M000100YI3'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'seventeen' => ['91350100M000100Y4'];
        yield 'nineteen' => ['91350100M000100Y431'];
        yield 'letter in the division' => ['913501A0M000100Y43'];
        yield 'letter in the division first digit' => ['91A50100M000100Y43'];
        yield 'symbol' => ['91350100M000100Y4-'];
        yield 'hyphens' => ['9135-0100-M000-100Y-43'];
        yield 'trailing newline' => ["91350100M000100Y43\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('USCC has an invalid format.', '/') . '\z/');

        UnifiedSocialCreditCode::from($value);
    }
}
