<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit;

use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\CH\Uid;
use MSSTC4PHP\ValueObject\Organisations\CN\UnifiedSocialCreditCode;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber as EuVatNumber;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\FR\Siren;
use MSSTC4PHP\ValueObject\Organisations\FR\Siret;
use MSSTC4PHP\ValueObject\Organisations\GB\CompanyNumber;
use MSSTC4PHP\ValueObject\Organisations\GB\VatNumber;
use MSSTC4PHP\ValueObject\Organisations\IN\Gstin;
use MSSTC4PHP\ValueObject\Organisations\IT\PartitaIva;
use MSSTC4PHP\ValueObject\Organisations\JP\CorporateNumber;
use MSSTC4PHP\ValueObject\Organisations\JP\QualifiedInvoiceIssuerNumber;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use MSSTC4PHP\ValueObject\Organisations\PL\Nip;
use MSSTC4PHP\ValueObject\Organisations\PL\Regon;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use MSSTC4PHP\ValueObject\Organisations\US\Ein;
use MSSTC4PHP\ValueObject\Support\AbstractStringValueObject;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * The contract every organisation value object keeps. Each class adds one row: the class, its longest accepted value
 * and samples it refuses, one per refusal reason it can give.
 */
#[CoversNothing]
final class OrganisationContractTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string<AbstractStringValueObject>|null, string, list<string>}>
     */
    public static function classes(): iterable
    {
        $rows = self::rows();

        foreach ($rows as $class => [$longest, $refused]) {
            yield $class => [$class, $longest, $refused];
        }

        if ($rows === []) {
            yield 'no organisation class yet' => [null, '', []];
        }
    }

    public function testTheExceptionIsFinalAndExtendsTheVoBaseBase(): void
    {
        $reflection = new ReflectionClass(InvalidOrganisationIdentifierException::class);

        self::assertTrue($reflection->isFinal());
        self::assertTrue($reflection->isSubclassOf(InvalidValueObjectException::class));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testTheClassIsFinalAndStringBacked(?string $class, string $longest, array $refused): void
    {
        $reflection = new ReflectionClass($this->registered($class));

        self::assertTrue($reflection->isFinal());
        self::assertTrue($reflection->isSubclassOf(AbstractStringValueObject::class));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testMaxLengthIsTheLongestSampleLength(?string $class, string $longest, array $refused): void
    {
        self::assertSame(\mb_strlen($longest), \constant($this->registered($class) . '::MAX_LENGTH'));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testTheValueSurvivesSerialization(?string $class, string $longest, array $refused): void
    {
        $value = $this->registered($class)::from($longest);

        self::assertEquals($value, \unserialize(\serialize($value)));
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     * @param list<string> $refused
     */
    #[DataProvider('classes')]
    public function testTheRefusalCarriesNoPartOfTheInput(?string $class, string $longest, array $refused): void
    {
        $registered = $this->registered($class);

        foreach ($refused as $sample) {
            try {
                $registered::from($sample);
                self::fail('The refused sample was accepted.');
            } catch (InvalidOrganisationIdentifierException $e) {
                self::assertStringNotContainsString($sample, $e->getMessage());

                for ($i = 0; $i + 3 <= \strlen($sample); $i++) {
                    self::assertStringNotContainsString(\substr($sample, $i, 3), $e->getMessage());
                }
            }
        }
    }

    /**
     * @return array<class-string<AbstractStringValueObject>, array{non-empty-string, list<non-empty-string>}> class => [longest accepted sample, refused samples covering every reason]
     */
    private static function rows(): array
    {
        return [
            Abn::class => ['51824753556', ['51824753557', '04000000005', '5182475355']],
            Acn::class => ['000000019', ['000000018', '00000001']],
            Cnpj::class => ['12ABC34501DE35', ['12ABC34501DE36', '12ABC34501DE3']],
            Siren::class => ['732829320', ['73282932', '73282932X']],
            Siret::class => ['73282932000074', ['7328293200007', '7328293200007X']],
            CompanyNumber::class => ['SC123456', ['445790', 'SC12345X-']],
            VatNumber::class => ['123456789001', ['XI123456789', '12345']],
            EuVatNumber::class => ['NL123456789B01', ['123456789', 'GR123456789', 'DEDE123456789']],
            Ein::class => ['123456789', ['12345678', '12-345678X']],
            Uid::class => ['CHE109322551', ['CHE109322552', 'CHE100000160', 'CHE10932255']],
            UnifiedSocialCreditCode::class => ['91350100M000100Y43', ['91350100M000100Y4', '91350100M000100Y43X']],
            Gstin::class => ['27AAPFU0939F1ZV', ['27AAPFU0939F1Z', '27AAPFU0939F1ZVV']],
            PartitaIva::class => ['00743110157', ['00743110158', '0074311015']],
            CorporateNumber::class => ['7000012050002', ['8000012050002', '700001205000']],
            QualifiedInvoiceIssuerNumber::class => ['T7000012050002', ['7000012050002', 'T700001205000']],
            LegalEntityRfc::class => ['ÑAB010101AB1', ['ABC010101AB', 'ABC010101AB12']],
            Nip::class => ['1234563218', ['123456321', '12345632189']],
            Regon::class => ['12345678512347', ['12345678', '123456785123']],
            Ogrn::class => ['1027700132195', ['1027700132196', '102770013219']],
            Ogrnip::class => ['304500116000157', ['304500116000158', '30450011600015']],
            LegalEntityInn::class => ['7707083893', ['770708389', '77070838931']],
            Kpp::class => ['7736AB001', ['77360100', '7736AB0011']],
        ];
    }

    /**
     * @param class-string<AbstractStringValueObject>|null $class
     *
     * @return class-string<AbstractStringValueObject>
     */
    private function registered(?string $class): string
    {
        if ($class === null) {
            self::markTestSkipped('No organisation class registered yet.');
        }

        return $class;
    }
}
