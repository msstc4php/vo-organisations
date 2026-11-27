<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\CH;

use MSSTC4PHP\ValueObject\Organisations\CH\Uid;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\Internal\UidCheckDigit;
use MSSTC4PHP\ValueObject\Organisations\Internal\WeightedSum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Uid::class)]
#[UsesClass(UidCheckDigit::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
#[UsesClass(WeightedSum::class)]
final class UidTest extends TestCase
{
    public function testThePrintFormAndTheCompactFormAreTheSameValue(): void
    {
        $uid = Uid::from('che-109.322.551');

        self::assertSame('CHE109322551', (string) $uid);
        self::assertTrue($uid->equals(Uid::from('CHE109322551')));
        self::assertSame('CHE-109.322.551', $uid->formatted());
        self::assertSame('CHE109322551', (string) Uid::from($uid->formatted()));
        self::assertSame('CHE109322551', (string) Uid::from('che 109 322 551'));
    }

    public function testFromPartsComputesTheCheckDigit(): void
    {
        self::assertSame('CHE109322551', (string) Uid::fromParts('10932255'));
        self::assertSame('CHE100000070', (string) Uid::fromParts('10000007'));
    }

    public function testASerialWhoseCheckWouldBeTenIsNeverIssuedOnParse(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Swiss UID has a check digit that is never issued.', '/') . '\z/');

        Uid::from('CHE100000160');
    }

    public function testASerialWhoseCheckWouldBeTenIsNeverIssuedOnFromParts(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Swiss UID has a check digit that is never issued.', '/') . '\z/');

        Uid::fromParts('10000016');
    }

    public function testAWrongCheckIsRefused(): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Swiss UID has a wrong check digit.', '/') . '\z/');

        Uid::from('CHE109322552');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'no prefix' => ['109322551'];
        yield 'administrative prefix' => ['ADM109322551'];
        yield 'supplement' => ['CHE-109.322.551 MWST'];
        yield 'short' => ['CHE10932255'];
        yield 'long' => ['CHE1093225510'];
        yield 'letter' => ['CHE10932255X'];
        yield 'slashes' => ['CHE/109/322/551'];
        yield 'trailing newline' => ["CHE109322551\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Swiss UID has an invalid format.', '/') . '\z/');

        Uid::from($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedSerials(): iterable
    {
        yield 'empty' => [''];
        yield 'seven digits' => ['1093225'];
        yield 'nine digits' => ['109322551'];
        yield 'letter' => ['1093225X'];
        yield 'prefixed' => ['CHE10932255'];
        yield 'trailing newline' => ["10932255\n"];
    }

    #[DataProvider('malformedSerials')]
    public function testFromPartsRefusesAMalformedSerial(string $serial): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Swiss UID has an invalid format.', '/') . '\z/');

        Uid::fromParts($serial);
    }
}
