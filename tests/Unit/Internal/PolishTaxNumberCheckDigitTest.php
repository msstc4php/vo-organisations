<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\Organisations\Internal\PolishTaxNumberCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PolishTaxNumberCheckDigit::class)]
#[UsesClass(WeightedSum::class)]
final class PolishTaxNumberCheckDigitTest extends TestCase
{
    public function testTheBmfSample(): void
    {
        self::assertTrue(PolishTaxNumberCheckDigit::isValid('5260001246'));
    }

    public function testAWrongCheckDigit(): void
    {
        self::assertFalse(PolishTaxNumberCheckDigit::isValid('5260001247'));
    }

    public function testARemainderOfTenIsInvalidWhateverTheLastDigit(): void
    {
        foreach (\range(0, 9) as $last) {
            self::assertFalse(PolishTaxNumberCheckDigit::isValid('423096407' . $last));
        }
    }

    public function testAnotherShapeIsNotValid(): void
    {
        self::assertFalse(PolishTaxNumberCheckDigit::isValid('526000124'));
        self::assertFalse(PolishTaxNumberCheckDigit::isValid('52600012460'));
        self::assertFalse(PolishTaxNumberCheckDigit::isValid("5260001246\n"));
    }
}
