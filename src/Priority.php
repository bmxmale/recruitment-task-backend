<?php

declare(strict_types=1);

namespace App;

use LogicException;

enum Priority: string
{
    // TODO: Add the three priority cases.

    public function rank(): int
    {
        throw new LogicException('TODO: Priority::rank');
    }
}
