<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(LegalEntityInn::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class LegalEntityInnTest extends TestCase
{
    public function testValidInn(): void
    {
        $inn = LegalEntityInn::from('7707 083 893');

        self::assertSame('7707083893', (string) $inn);
        self::assertSame('77', $inn->taxAuthorityRegionCode());
    }

    public function testNoCheckIsEnforced(): void
    {
        self::assertSame('7707083894', (string) LegalEntityInn::from('7707083894'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function refused(): iterable
    {
        yield 'empty' => [''];
        yield 'nine digits' => ['770708389'];
        yield 'twelve digits' => ['500100732259'];
        yield 'letter' => ['770708389X'];
        yield 'trailing newline' => ["7707083893\n"];
    }

    #[DataProvider('refused')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Russian legal-entity INN has an invalid format.', '/') . '\z/');

        LegalEntityInn::from($value);
    }
}
