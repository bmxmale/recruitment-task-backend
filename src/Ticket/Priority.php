<?php

declare(strict_types=1);

namespace App\Ticket;

use LogicException;

enum Priority: string
{
    // TODO: Add the three priority cases.

    public function responseTimeHours(): int
    {
        throw new LogicException('TODO: Priority::responseTimeHours');
    }
}
