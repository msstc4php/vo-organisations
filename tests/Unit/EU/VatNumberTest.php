<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\EU;

use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\BmfVatCheckDigits;
use MSSTC4PHP\ValueObject\Organisations\Internal\DutchVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\IrishVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\ItalianCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\LithuanianVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\PolishTaxNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Remainder;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\UkVatCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\ViesFormats;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(VatNumber::class)]
#[CoversClass(ViesFormats::class)]
#[UsesClass(Input::class)]
#[UsesClass(BmfVatCheckDigits::class)]
#[UsesClass(DutchVatCheckDigit::class)]
#[UsesClass(IrishVatCheckDigit::class)]
#[UsesClass(ItalianCheckDigit::class)]
#[UsesClass(LithuanianVatCheckDigit::class)]
#[UsesClass(PolishTaxNumberCheckDigit::class)]
#[UsesClass(Remainder::class)]
#[UsesClass(UkVatCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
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

    /**
     * @return iterable<string, array{string}> the BMF document's own sample numbers
     */
    public static function bmfSamples(): iterable
    {
        yield 'AT' => ['ATU10223006'];
        yield 'BE' => ['BE0776091951'];
        yield 'DE' => ['DE111111125'];
        yield 'DK' => ['DK88146328'];
        yield 'EE' => ['EE100207415'];
        yield 'FI' => ['FI09853608'];
        yield 'HU 1' => ['HU21376414'];
        yield 'HU 2' => ['HU10597190'];
        yield 'IE old style' => ['IE8Z49289F'];
        yield 'IE new style 8' => ['IE3628739L'];
        yield 'IE new style 9' => ['IE3628739UA'];
        yield 'IT' => ['IT00000010215'];
        yield 'LT 9' => ['LT213179412'];
        yield 'LT 12' => ['LT290061371314'];
        yield 'LU' => ['LU10000356'];
        yield 'NL modulo 11' => ['NL010000446B01'];
        yield 'NL modulo 97' => ['NL123456789B13'];
        yield 'PL' => ['PL5260001246'];
        yield 'PT' => ['PT502757191'];
        yield 'SE' => ['SE556188840401'];
        yield 'SI' => ['SI15012557'];
        yield 'SK' => ['SK4030000007'];
        yield 'XI' => ['XI434031494'];
        yield 'XI branch' => ['XI434031494001'];
    }

    #[DataProvider('bmfSamples')]
    public function testTheBmfSamplesReportAValidCheck(string $value): void
    {
        self::assertTrue(VatNumber::from($value)->hasValidCheckDigit());
    }

    /**
     * @return iterable<string, array{string}> a sample with its check changed, and the BMF's own invalid SK sample
     */
    public static function wrongCheckSamples(): iterable
    {
        yield 'AT' => ['ATU10223007'];
        yield 'BE' => ['BE0776091952'];
        yield 'DE' => ['DE111111126'];
        yield 'DK' => ['DK88146329'];
        yield 'EE' => ['EE100207416'];
        yield 'FI' => ['FI09853609'];
        yield 'HU' => ['HU21376415'];
        yield 'IE old style' => ['IE8Z49289G'];
        yield 'IE new style 8' => ['IE3628739M'];
        yield 'IE new style 9' => ['IE3628739UB'];
        yield 'IT' => ['IT00000010216'];
        yield 'LT 9' => ['LT213179413'];
        yield 'LT 12' => ['LT290061371315'];
        yield 'LU' => ['LU10000357'];
        yield 'NL modulo 11' => ['NL010000447B01'];
        yield 'NL modulo 97' => ['NL123456789B14'];
        yield 'PL' => ['PL5260001247'];
        yield 'PT' => ['PT502757192'];
        yield 'SE' => ['SE556188840501'];
        yield 'SI' => ['SI15012558'];
        yield 'SK' => ['SK4030000008'];
        yield 'SK BMF invalid sample' => ['SK5407062531'];
        yield 'XI' => ['XI434031495'];
        yield 'XI branch' => ['XI434031495001'];
    }

    #[DataProvider('wrongCheckSamples')]
    public function testAWrongCheckIsReportedNotRefused(string $value): void
    {
        self::assertFalse(VatNumber::from($value)->hasValidCheckDigit());
    }

    public function testPrefixesWithoutAPublishedRuleHaveNoCheck(): void
    {
        foreach (['FR40303265045', 'BG1234567890', 'CY12345678L', 'CZ12345678', 'EL123456789', 'ES12345678Z',
            'HR12345678901', 'LV12345678901', 'MT12345678', 'RO12'] as $value) {
            self::assertNull(VatNumber::from($value)->hasValidCheckDigit(), $value);
        }
    }

    public function testIrishShapesNoPublishedVersionCoversHaveNoCheck(): void
    {
        self::assertNull(VatNumber::from('IE1234567TW')->hasValidCheckDigit());
        self::assertNull(VatNumber::from('IE1S23456LA')->hasValidCheckDigit());
    }

    public function testNorthernIrelandGovernmentAndHealthNumbersHaveNoCheck(): void
    {
        self::assertNull(VatNumber::from('XIGD001')->hasValidCheckDigit());
        self::assertNull(VatNumber::from('XIHA599')->hasValidCheckDigit());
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
