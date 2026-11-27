<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\RU;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\RegistrationNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\Remainder;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use MSSTC4PHP\ValueObject\Organisations\RU\RegistrationNumberFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegistrationNumberFactory::class)]
#[UsesClass(Kpp::class)]
#[UsesClass(LegalEntityInn::class)]
#[UsesClass(Ogrn::class)]
#[UsesClass(Ogrnip::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(RegistrationNumberCheckDigit::class)]
#[UsesClass(Remainder::class)]
#[UsesClass(Rules::class)]
final class RegistrationNumberFactoryTest extends TestCase
{
    private const string MESSAGE = 'Russian registration number fits no class (OGRN 13, OGRNIP 15, legal-entity INN 10, KPP 9 characters); a person\'s INN is msstc4php/vo-documents RU\Inn.';

    public function testEachLengthGivesItsClass(): void
    {
        self::assertInstanceOf(Ogrn::class, RegistrationNumberFactory::fromString('1027700132195'));
        self::assertInstanceOf(Ogrnip::class, RegistrationNumberFactory::fromString('304500116000157'));
        self::assertInstanceOf(LegalEntityInn::class, RegistrationNumberFactory::fromString('7707083893'));
        self::assertInstanceOf(Kpp::class, RegistrationNumberFactory::fromString('773601001'));
    }

    public function testLengthIsMeasuredAfterCompacting(): void
    {
        self::assertSame('773601001', (string) RegistrationNumberFactory::fromString('7736 01 001'));
    }

    public function testTheChosenClassStillEnforcesItsOwnRules(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('OGRN has a wrong check digit.', '/') . '\z/');

        RegistrationNumberFactory::fromString('1027700132196');
    }

    public function testEveryRefusedInputGivesTheSameSingleMessage(): void
    {
        $messages = [];
        foreach (['500100732259', '12345', ''] as $value) {
            try {
                RegistrationNumberFactory::fromString($value);
                self::fail('The value was accepted.');
            } catch (InvalidOrganisationIdentifierException $e) {
                $messages[] = $e->getMessage();
            }
        }

        self::assertSame([self::MESSAGE, self::MESSAGE, self::MESSAGE], $messages);
    }

    public function testTryFromStringReturnsNullWhenNothingFits(): void
    {
        self::assertNull(RegistrationNumberFactory::tryFromString('500100732259'));
        self::assertNull(RegistrationNumberFactory::tryFromString('12345'));
        self::assertNull(RegistrationNumberFactory::tryFromString('1027700132196'));
    }

    public function testTryFromStringReturnsTheMatch(): void
    {
        self::assertInstanceOf(Ogrn::class, RegistrationNumberFactory::tryFromString('1027700132195'));
        self::assertInstanceOf(Kpp::class, RegistrationNumberFactory::tryFromString('773601001'));
    }
}
