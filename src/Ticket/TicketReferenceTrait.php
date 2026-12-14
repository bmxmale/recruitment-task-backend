<?php

declare(strict_types=1);

namespace App\Ticket;

use LogicException;

trait TicketReferenceTrait
{
    protected function ticketReference(int $id): string
    {
        throw new LogicException('TODO: TicketReferenceTrait::ticketReference');
    }
}
