<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\EU;

use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\ItalianCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\ViesFormats;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(VatNumber::class)]
#[CoversClass(ViesFormats::class)]
#[UsesClass(Input::class)]
#[UsesClass(ItalianCheckDigit::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class VatNumberTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}> prefix => [valid, invalid]
     */
    public static function perPrefix(): iterable
    {
        yield 'AT' => ['ATU12345678', 'AT12345678'];
        yield 'BE' => ['BE0123456789', 'BE2123456789'];
        yield 'BG' => ['BG1234567890', 'BG12345678'];
        yield 'CY' => ['CY12345678L', 'CY123456789'];
        yield 'CZ' => ['CZ12345678', 'CZ1234567'];
        yield 'DE' => ['DE123456789', 'DE12345678'];
        yield 'DK' => ['DK12 34 56 78', 'DK1234567'];
        yield 'EE' => ['EE123456789', 'EE12345678'];
        yield 'EL' => ['EL123456789', 'EL12345678'];
        yield 'ES' => ['ESX1234567X', 'ES123456789'];
        yield 'FI' => ['FI12345678', 'FI1234567'];
        yield 'FR' => ['FRXX123456789', 'FR1234567890'];
        yield 'HR' => ['HR12345678901', 'HR1234567890'];
        yield 'HU' => ['HU12345678', 'HU1234567'];
        yield 'IE' => ['IE1S23456L', 'IE1234567'];
        yield 'IT' => ['IT00743110157', 'IT0074311015'];
        yield 'LT' => ['LT123456789012', 'LT1234567890'];
        yield 'LU' => ['LU12345678', 'LU1234567'];
        yield 'LV' => ['LV12345678901', 'LV1234567890'];
        yield 'MT' => ['MT12345678', 'MT1234567'];
        yield 'NL' => ['NL123456789B01', 'NL12345678901'];
        yield 'PL' => ['PL1234567890', 'PL123456789'];
        yield 'PT' => ['PT123456789', 'PT12345678'];
        yield 'RO' => ['RO12', 'RO1'];
        yield 'SE' => ['SE123456789001', 'SE12345678900'];
        yield 'SI' => ['SI12345678', 'SI1234567'];
        yield 'SK' => ['SK1234567890', 'SK123456789'];
        yield 'XI' => ['XI123456789', 'XI12345678'];
    }

    #[DataProvider('perPrefix')]
    public function testEachPrefixAcceptsItsShapeAndRefusesAnother(string $valid, string $invalid): void
    {
        self::assertSame(\strtr($valid, [' ' => '']), (string) VatNumber::from($valid));

        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('EU VAT number has an invalid format.', '/') . '\z/');

        VatNumber::from($invalid);
    }

    public function testSeparatorsAndCaseAreNormalised(): void
    {
        $vat = VatNumber::from('de 123.456-789');

        self::assertSame('DE123456789', (string) $vat);
        self::assertSame('DE', $vat->countryPrefix());
        self::assertSame('123456789', $vat->nationalNumber());
        self::assertSame(CountryCode::DE, $vat->country());
    }

    public function testGreeceIsElAndMapsToGr(): void
    {
        $vat = VatNumber::from('EL123456789');

        self::assertSame('EL', $vat->countryPrefix());
        self::assertSame(CountryCode::GR, $vat->country());
    }

    public function testNorthernIrelandIsXiAndMapsToGb(): void
    {
        $vat = VatNumber::from('XIGD001');

        self::assertSame('XI', $vat->countryPrefix());
        self::assertSame('GD001', $vat->nationalNumber());
        self::assertSame(CountryCode::GB, $vat->country());
        self::assertSame('XIHA599', (string) VatNumber::from('XI HA599'));
        self::assertSame('XI123456789001', (string) VatNumber::from('XI 123 4567 89 001'));
    }

    public function testTheItalianCheckIsReportedNotEnforced(): void
    {
        self::assertTrue(VatNumber::from('IT00743110157')->hasValidCheckDigit());
        self::assertFalse(VatNumber::from('IT00743110158')->hasValidCheckDigit());
    }

    public function testOtherCountriesHaveNoCheck(): void
    {
        self::assertNull(VatNumber::from('FR40303265045')->hasValidCheckDigit());
        self::assertNull(VatNumber::from('PL1234563218')->hasValidCheckDigit());
    }

    public function testIrishShapes(): void
    {
        foreach (['IE1234567T', 'IE1234567TW', 'IE8Z49289F', 'IE1+23456L'] as $value) {
            self::assertSame($value, (string) VatNumber::from($value));
        }

        foreach (['IE1234567', 'IE1234567TWX'] as $value) {
            try {
                VatNumber::from($value);
                self::fail('Accepted.');
            } catch (InvalidOrganisationIdentifierException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testSpanishNumbersNeedALetterAtOneEnd(): void
    {
        self::assertSame('ES12345678Z', (string) VatNumber::from('ES12345678Z'));
        self::assertSame('ESA12345678', (string) VatNumber::from('ESA12345678'));
        self::assertSame('ESA1234567B', (string) VatNumber::from('ESA1234567B'));
    }

    public function testTheLongestValuesAreFourteenCharacters(): void
    {
        self::assertSame(14, \strlen((string) VatNumber::from('NL123456789B01')));
        self::assertSame(14, \strlen((string) VatNumber::from('XI123456789001')));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function refused(): iterable
    {
        yield 'bare number' => ['123456789', 'EU VAT number has no country prefix.'];
        yield 'empty' => ['', 'EU VAT number has no country prefix.'];
        yield 'one letter' => ['D123456789', 'EU VAT number has no country prefix.'];
        yield 'greece as GR' => ['GR123456789', 'EU VAT number has an unknown country prefix.'];
        yield 'northern ireland as GB' => ['GB123456789', 'EU VAT number has an unknown country prefix.'];
        yield 'unknown prefix' => ['XX123456789', 'EU VAT number has an unknown country prefix.'];
        yield 'austria without U' => ['AT12345678', 'EU VAT number has an invalid format.'];
        yield 'trailing newline' => ["DE123456789\n", 'EU VAT number has an invalid format.'];
        yield 'doubled prefix' => ['DEDE123456789', 'EU VAT number has an invalid format.'];
    }

    #[DataProvider('refused')]
    public function testRefusals(string $value, string $message): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote($message, '/') . '\z/');

        VatNumber::from($value);
    }

    public function testViesListsNeitherGrNorGb(): void
    {
        self::assertNull(ViesFormats::pattern('GB'));
        self::assertNull(ViesFormats::pattern('GR'));
        self::assertNotNull(ViesFormats::pattern('XI'));
    }
}
