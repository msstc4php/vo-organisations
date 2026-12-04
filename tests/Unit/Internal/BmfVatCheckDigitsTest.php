<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\Organisations\Internal\BmfVatCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\DutchVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\IrishVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\ItalianCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\LithuanianVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\PolishTaxNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Remainder;
use MSSTC4PHP\ValueObject\Organisations\Internal\UkVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BmfVatCheckDigits::class)]
#[CoversClass(DutchVatCheckDigit::class)]
#[CoversClass(IrishVatCheckDigit::class)]
#[CoversClass(LithuanianVatCheckDigit::class)]
#[UsesClass(ItalianCheckDigit::class)]
#[UsesClass(PolishTaxNumberCheckDigit::class)]
#[UsesClass(Remainder::class)]
#[UsesClass(UkVatCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
final class BmfVatCheckDigitsTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string, bool|null}> constructed to reach the edge of each rule
     */
    public static function edges(): iterable
    {
        yield 'AT zero digits give 6' => ['AT', 'U00000006', true];
        yield 'BE remainder 0 gives 97' => ['BE', '0178256997', true];
        yield 'BE remainder 0, 00 is wrong' => ['BE', '0178256900', false];
        yield 'DE R = 10 gives 0' => ['DE', '457622050', true];
        yield 'DE R = 10, 9 is wrong' => ['DE', '457622059', false];
        yield 'EE sum divisible by 10 gives 0' => ['EE', '101917050', true];
        yield 'FI remainder 0 gives 0' => ['FI', '56461850', true];
        yield 'FI remainder 0, 1 is wrong' => ['FI', '56461851', false];
        yield 'FI R = 10 is invalid' => ['FI', '02157360', false];
        yield 'HU units 0 gives 0' => ['HU', '10597190', true];
        yield 'LU remainder below 10 is padded' => ['LU', '00000000', true];
        yield 'PT remainder 0 gives 0' => ['PT', '957229690', true];
        yield 'PT remainder 1 gives 0' => ['PT', '901341100', true];
        yield 'PT remainder 1, 1 is wrong' => ['PT', '901341101', false];
        yield 'SI R = 10 gives 0' => ['SI', '65024290', true];
        yield 'SI R = 11 is invalid' => ['SI', '28344820', false];
        yield 'PL R = 10 is invalid' => ['PL', '4230964070', false];
        yield 'LT 9 second pass gives 0' => ['LT', '454805510', true];
        yield 'LT 9 second pass, 1 is wrong' => ['LT', '454805511', false];
        yield 'LT 12 second pass gives 0' => ['LT', '177614490610', true];
        yield 'LT 12 second pass' => ['LT', '859658041116', true];
        yield 'LT 12 second pass, wrong' => ['LT', '859658041115', false];
        yield 'NL modulo 11 is 10, falls to modulo 97' => ['NL', '732436000B01', false];
        yield 'NL modulo 97 with symbols' => ['NL', '8+3450+85093', true];
        yield 'NL modulo 97 digits only after 9' => ['NL', '123456789B13', true];
        yield 'NL without B is judged by modulo 97 only' => ['NL', '010000446X01', false];
        yield 'IE old style with plus' => ['IE', '1+23456W', true];
        yield 'IE new style W' => ['IE', '1374242W', true];
        yield 'IE nine characters with a letter at C2' => ['IE', '1S23456LA', null];
        yield 'IE nine characters, C9 outside A-I' => ['IE', '1234567TW', null];
        yield 'IE nine characters, C9 J' => ['IE', '3628739UJ', null];
        yield 'IE eight characters, C8 beyond W' => ['IE', '3628739X', false];
        yield 'SK short' => ['SK', '403000000', false];
        yield 'AT short' => ['AT', 'U1022300', false];
        yield 'BE letters' => ['BE', '07760919A1', false];
        yield 'XI short' => ['XI', '43403149', false];
        yield 'unlisted prefix' => ['FR', '40303265045', null];
        yield 'unlisted prefix GB' => ['GB', '434031494', null];
    }

    #[DataProvider('edges')]
    public function testEdges(string $prefix, string $body, ?bool $expected): void
    {
        self::assertSame($expected, BmfVatCheckDigits::report($prefix, $body));
    }

    public function testEveryListedPrefixAnswersAndNoOtherDoes(): void
    {
        $listed = ['AT', 'BE', 'DE', 'DK', 'EE', 'FI', 'HU', 'IT', 'LT', 'LU', 'NL', 'PL', 'PT', 'SE', 'SI', 'SK', 'XI'];

        foreach ($listed as $prefix) {
            self::assertNotNull(BmfVatCheckDigits::report($prefix, '!'), $prefix);
        }

        foreach (['BG', 'CY', 'CZ', 'EL', 'ES', 'FR', 'HR', 'LV', 'MT', 'RO', 'GB'] as $prefix) {
            self::assertNull(BmfVatCheckDigits::report($prefix, '123456789'), $prefix);
        }
    }
}
