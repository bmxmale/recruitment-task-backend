<?php

declare(strict_types=1);

namespace App\Ticket;

use LogicException;

final class TicketSubjectSorter
{
    /**
     * @template T of array{subject: string}
     * @param array<array-key, T> $tickets
     * @return array<array-key, T>
     */
    public function sort(array $tickets): array
    {
        throw new LogicException('TODO: TicketSubjectSorter::sort');
    }
}
