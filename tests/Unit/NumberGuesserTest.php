<?php

declare(strict_types=1);

use App\Search\NumberGuesser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NumberGuesserTest extends TestCase
{
    public static function hiddenNumbers(): iterable
    {
        yield 'inside range' => [1, 1000000, 743613, 743613, 20];
        yield 'lower boundary' => [-10, 10, -10, -10, 5];
        yield 'upper boundary' => [-10, 10, 10, 10, 5];
        yield 'outside range' => [1, 100, 101, null, 7];
        yield 'singleton' => [5, 5, 5, 5, 1];
        yield 'empty range' => [9, 8, 8, null, 0];
    }

    #[DataProvider('hiddenNumbers')]
    public function testFindsHiddenNumberWithFewComparisons(
        int $min,
        int $max,
        int $hidden,
        ?int $expected,
        int $maxComparisons,
    ): void {
        $comparisons = 0;
        $compare = static function (int $guess) use ($hidden, $min, $max, $maxComparisons, &$comparisons): int {
            self::assertLessThanOrEqual($maxComparisons, ++$comparisons);
            self::assertGreaterThanOrEqual($min, $guess);
            self::assertLessThanOrEqual($max, $guess);

            return $hidden <=> $guess;
        };

        self::assertSame($expected, (new NumberGuesser())->find($min, $max, $compare));
    }
}
