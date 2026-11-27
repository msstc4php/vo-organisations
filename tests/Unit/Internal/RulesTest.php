<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\Organisations\Internal\Reason;
use MSSTC4PHP\ValueObject\Organisations\Internal\Rules;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Rules::class)]
#[CoversClass(Reason::class)]
final class RulesTest extends TestCase
{
    /**
     * @return iterable<string, array{non-empty-string, non-empty-string}>
     */
    public static function reasons(): iterable
    {
        yield 'format' => [Reason::INVALID_FORMAT, 'ABN has an invalid format.'];
        yield 'check digit' => [Reason::WRONG_CHECK_DIGIT, 'ABN has a wrong check digit.'];
        yield 'check character' => [Reason::WRONG_CHECK_CHARACTER, 'ABN has a wrong check character.'];
        yield 'never issued' => [Reason::NEVER_ISSUED, 'ABN has a check digit that is never issued.'];
        yield 'no prefix' => [Reason::NO_PREFIX, 'ABN has no country prefix.'];
        yield 'unknown prefix' => [Reason::UNKNOWN_PREFIX, 'ABN has an unknown country prefix.'];
    }

    /**
     * @param non-empty-string $reason
     */
    #[DataProvider('reasons')]
    public function testFailBuildsTheTypeAndReasonMessage(string $reason, string $message): void
    {
        $exception = Rules::fail('ABN', $reason);

        self::assertSame($message, $exception->getMessage());
    }
}
