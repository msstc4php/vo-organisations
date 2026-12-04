<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit;

use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\CN\UnifiedSocialCreditCode;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber as EuVatNumber;
use MSSTC4PHP\ValueObject\Organisations\FR\Siren;
use MSSTC4PHP\ValueObject\Organisations\FR\Siret;
use MSSTC4PHP\ValueObject\Organisations\GB\CompanyNumber;
use MSSTC4PHP\ValueObject\Organisations\GB\VatNumber as GbVatNumber;
use MSSTC4PHP\ValueObject\Organisations\IN\Gstin;
use MSSTC4PHP\ValueObject\Organisations\JP\QualifiedInvoiceIssuerNumber;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use MSSTC4PHP\ValueObject\Organisations\PL\Nip;
use MSSTC4PHP\ValueObject\Organisations\PL\Regon;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use MSSTC4PHP\ValueObject\Organisations\US\Ein;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

#[CoversNothing]
final class ApiAbsenceTest extends TestCase
{
    private const array F_CLASSES = [
        Nip::class, Regon::class, LegalEntityInn::class, Kpp::class, EuVatNumber::class, UnifiedSocialCreditCode::class,
        Siren::class, Siret::class, CompanyNumber::class, GbVatNumber::class, Gstin::class,
        QualifiedInvoiceIssuerNumber::class, LegalEntityRfc::class, Ein::class,
    ];

    private const array BRANCH_E_WITHOUT_REPORT = [Ogrn::class, Ogrnip::class];

    /**
     * @return iterable<string, array{class-string, string}>
     */
    public static function absent(): iterable
    {
        foreach (self::F_CLASSES as $class) {
            yield $class . '::fromParts' => [$class, 'fromParts'];
        }

        foreach ([...self::F_CLASSES, ...self::BRANCH_E_WITHOUT_REPORT] as $class) {
            if (\in_array($class, [EuVatNumber::class, GbVatNumber::class, Nip::class], true)) {
                continue;
            }

            yield $class . '::hasValidCheckDigit' => [$class, 'hasValidCheckDigit'];
        }

        yield Cnpj::class . '::isHeadOffice' => [Cnpj::class, 'isHeadOffice'];
        yield Ogrnip::class . '::masked' => [Ogrnip::class, 'masked'];
        yield EuVatNumber::class . '::masked' => [EuVatNumber::class, 'masked'];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('absent')]
    public function testTheMethodIsNotPartOfTheClass(string $class, string $method): void
    {
        self::assertFalse(new ReflectionClass($class)->hasMethod($method));
    }
}
