<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Tests\Unit\Internal;

use MSSTC4PHP\ValueObject\Organisations\Internal\BmfVatCheckDigits;
use Override;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * Pins DE, LT (nine digits) and NL against implementations written separately in this test, on a fixed seed.
 */
#[CoversNothing]
final class BmfVatCheckDigitsDifferentialTest extends TestCase
{
    private const string NL_ALPHABET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ+*';

    #[Override]
    protected function setUp(): void
    {
        mt_srand(20261204);
    }

    public function testGermany(): void
    {
        $hits = 0;
        for ($i = 0; $i < 400; $i++) {
            $first = mt_rand(1, 9) . $this->digits(7);
            $check = $this->germanCheck($first);
            $body = $first . ($i % 2 === 0 ? (string) $check : (string) (($check + mt_rand(1, 9)) % 10));
            $expected = $i % 2 === 0;

            self::assertSame($expected, BmfVatCheckDigits::report('DE', $body), $body);
            $hits += $expected ? 1 : 0;
        }

        self::assertSame(200, $hits);
    }

    public function testLithuaniaNineDigits(): void
    {
        for ($i = 0; $i < 400; $i++) {
            $first = $this->digits(7) . '1';
            $check = $this->lithuanianCheck($first);
            $body = $first . ($i % 2 === 0 ? (string) $check : (string) (($check + mt_rand(1, 9)) % 10));

            self::assertSame($i % 2 === 0, BmfVatCheckDigits::report('LT', $body), $body);
        }
    }

    public function testNetherlands(): void
    {
        $valid = 0;
        for ($i = 0; $i < 30000; $i++) {
            $body = $this->randomNlBody($i);

            $expected = $this->dutchValid($body);
            $valid += $expected ? 1 : 0;

            self::assertSame($expected, BmfVatCheckDigits::report('NL', $body), $body);
        }

        self::assertGreaterThan(100, $valid);
    }

    private function digits(int $count): string
    {
        $digits = '';
        for ($i = 0; $i < $count; $i++) {
            $digits .= (string) mt_rand(0, 9);
        }

        return $digits;
    }

    private function germanCheck(string $eight): int
    {
        $product = 10;
        foreach (str_split($eight) as $char) {
            $sum = ((int) $char + $product) % 10;
            $product = (($sum === 0 ? 10 : $sum) * 2) % 11;
        }

        return 11 - $product === 10 ? 0 : 11 - $product;
    }

    private function lithuanianCheck(string $eight): int
    {
        $digits = array_map(intval(...), str_split($eight));
        $r1 = array_sum(array_map(static fn (int $d, int $i): int => $d * ($i + 1), $digits, array_keys($digits))) % 11;
        if ($r1 !== 10) {
            return $r1;
        }

        $second = [3, 4, 5, 6, 7, 8, 9, 1];
        $r2 = array_sum(array_map(static fn (int $d, int $w): int => $d * $w, $digits, $second)) % 11;

        return $r2 === 10 ? 0 : $r2;
    }

    private function randomNlBody(int $round): string
    {
        $body = '';
        if ($round % 3 === 0) {
            $body = $this->digits(8);
            $a1 = 0;
            foreach (str_split($body) as $index => $char) {
                $a1 += (int) $char * (9 - $index);
            }
            $body .= $a1 % 11 === 10 ? '0' : (string) ($a1 % 11);

            return $body . ($round % 2 === 0 ? 'B' : 'X') . $this->digits(2);
        }

        for ($i = 0; $i < 12; $i++) {
            $body .= self::NL_ALPHABET[mt_rand(0, 37)];
        }

        return $body;
    }

    private function dutchValid(string $body): bool
    {
        if (preg_match('/\A([0-9]{8})([0-9])B[0-9]{2}\z/', $body, $m) === 1) {
            $a1 = 0;
            foreach (str_split($m[1]) as $index => $char) {
                $a1 += (int) $char * (9 - $index);
            }

            if ($a1 % 11 !== 10 && $a1 % 11 === (int) $m[2]) {
                return true;
            }
        }

        $digits = '';
        foreach (str_split('NL' . $body) as $char) {
            $digits .= match (true) {
                $char === '+' => '36',
                $char === '*' => '37',
                ctype_alpha($char) => (string) (ord($char) - 55),
                default => $char,
            };
        }

        $rest = 0;
        foreach (str_split($digits, 6) as $chunk) {
            $rest = (int) ($rest . $chunk) % 97;
        }

        return $rest === 1;
    }
}
