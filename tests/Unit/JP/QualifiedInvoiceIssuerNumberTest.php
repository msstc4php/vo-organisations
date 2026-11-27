<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\JP;

use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use MSSTC4PHP\ValueObject\Organisations\Internal\Input;
use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use MSSTC4PHP\ValueObject\Organisations\Internal\Slice;
use MSSTC4PHP\ValueObject\Organisations\JP\QualifiedInvoiceIssuerNumber;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(QualifiedInvoiceIssuerNumber::class)]
#[UsesClass(Input::class)]
#[UsesClass(Reason::class)]
#[UsesClass(Rules::class)]
#[UsesClass(Slice::class)]
final class QualifiedInvoiceIssuerNumberTest extends TestCase
{
    public function testLowercaseTIsUppercasedAndDigitsDecoded(): void
    {
        $number = QualifiedInvoiceIssuerNumber::from('t7000012050002');

        self::assertSame('T7000012050002', (string) $number);
        self::assertSame('7000012050002', $number->digits());
    }

    public function testSeparatorsAreDropped(): void
    {
        self::assertSame('T7000012050002', (string) QualifiedInvoiceIssuerNumber::from('T-7000 0120 50002'));
    }

    public function testNtaSampleNumbersFailingTheCorporateNumberCheckAreAccepted(): void
    {
        self::assertSame('T8040001999011', (string) QualifiedInvoiceIssuerNumber::from('T8040001999011'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformed(): iterable
    {
        yield 'empty' => [''];
        yield 'no prefix' => ['7000012050002'];
        yield 'short' => ['T700001205000'];
        yield 'long' => ['T70000120500020'];
        yield 'letter' => ['T700001205000X'];
        yield 'other prefix' => ['X7000012050002'];
        yield 'trailing newline' => ["T7000012050002\n"];
    }

    #[DataProvider('malformed')]
    public function testMalformedInputIsRefused(string $value): void
    {
        $this->expectException(InvalidOrganisationIdentifierException::class);
        $this->expectExceptionMessageMatches('/\A' . preg_quote('Japanese qualified invoice issuer number has an invalid format.', '/') . '\z/');

        QualifiedInvoiceIssuerNumber::from($value);
    }
}
