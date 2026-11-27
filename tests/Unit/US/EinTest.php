<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\US;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\EinPrefixes;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\US\Ein;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Ein::class)]
#[UsesClass(EinPrefixes::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class EinTest extends TestCase
{
    public function testThePrintFormAndTheCompactFormAreTheSameValue(): void
    {
        $ein = Ein::from('12-3456789');

        self::assertSame('123456789', (string) $ein);
        self::assertSame('12', $ein->prefix());
        self::assertSame('12-3456789', $ein->formatted());
        self::assertTrue($ein->isAssignedPrefix());
        self::assertTrue($ein->equals(Ein::from('12 3456789')));
    }

    public function testALeadingZeroIsKept(): void
    {
        $ein = Ein::from('01-2345678');

        self::assertSame('012345678', (string) $ein);
        self::assertSame('01', $ein->prefix());
        self::assertTrue($ein->isAssignedPrefix());
    }

    public function testAPrefixAbsentFromTheIrsTableIsAcceptedAndReported(): void
    {
        $ein = Ein::from('07-1234567');

        self::assertSame('071234567', (string) $ein);
        self::assertFalse($ein->isAssignedPrefix());
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function prefixes(): iterable
    {
        foreach (['01', '06', '10', '16', '20', '27', '30', '39', '40', '48', '50', '59', '60', '68', '71', '77', '80', '88', '90', '95', '98', '99'] as $prefix) {
            yield 'assigned ' . $prefix => [$prefix, true];
        }

        foreach (['00', '07', '08', '09', '17', '19', '28', '29', '49', '69', '70', '78', '79', '89', '96', '97'] as $prefix) {
            yield 'unassigned ' . $prefix => [$prefix, false];
        }
    }

    #[DataProvider('prefixes')]
    public function testThePrefixIsReportedAgainstTheIrsTable(string $prefix, bool $assigned): void
    {
        self::assertSame($assigned, EinPrefixes::isAssigned($prefix));
        self::assertSame($assigned, Ein::from($prefix . '1234567')->isAssignedPrefix());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'eight digits' => ['12345678'];
        yield 'ten digits' => ['1234567890'];
        yield 'letter' => ['12-345678A'];
        yield 'dot separator' => ['12.3456789'];
        yield 'trailing newline' => ["123456789\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('EIN has an invalid format.', '/') . '\z/');

        Ein::from($value);
    }
}
