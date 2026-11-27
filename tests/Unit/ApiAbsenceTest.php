<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit;

use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber;
use MSSTC4PHP\ValueObject\Organisations\PL\Nip;
use MSSTC4PHP\ValueObject\Organisations\PL\Regon;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

#[CoversNothing]
final class ApiAbsenceTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string, string}>
     */
    public static function absent(): iterable
    {
        foreach ([Nip::class, Regon::class, LegalEntityInn::class, Kpp::class, VatNumber::class] as $class) {
            yield $class . '::fromParts' => [$class, 'fromParts'];
        }

        foreach ([Nip::class, Regon::class, Ogrn::class, Ogrnip::class, LegalEntityInn::class, Kpp::class] as $class) {
            yield $class . '::hasValidCheckDigit' => [$class, 'hasValidCheckDigit'];
        }

        yield Ogrnip::class . '::masked' => [Ogrnip::class, 'masked'];
        yield VatNumber::class . '::masked' => [VatNumber::class, 'masked'];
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
