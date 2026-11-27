<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Internal;

use LogicException;

/**
 * A substring that is proven non-empty for the type system.
 *
 * @internal
 */
final class Slice
{
    private function __construct()
    {
    }

    /**
     * @return non-empty-string
     *
     * @throws LogicException when the slice is empty
     */
    public static function of(string $value, int $offset, ?int $length = null): string
    {
        $slice = \substr($value, $offset, $length);

        if ($slice === '') {
            throw new LogicException('Empty slice.');
        }

        return $slice;
    }
}
