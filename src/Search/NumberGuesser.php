<?php

declare(strict_types=1);

namespace App\Search;

use Closure;
use LogicException;

final class NumberGuesser
{
    /** @param Closure(int): int $compare Returns the sign of hidden number minus guess. */
    public function find(int $min, int $max, Closure $compare): ?int
    {
        throw new LogicException('TODO: NumberGuesser::find');
    }
}
