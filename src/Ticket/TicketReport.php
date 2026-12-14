<?php

declare(strict_types=1);

namespace App\Ticket;

use LogicException;

final class TicketReport
{
    use CategoryPathTrait;

    /**
     * @param list<array{id: int, subject: string, team: string, agent: ?string, category_id: int, priority: string}> $rows
     * @return array<int, array{id: int, subject: string, team: string, agent: ?string, priority: string, category_path: string}>
     */
    public function build(array $rows, array $categories): array
    {
        $tickets = [];

        foreach ($rows as $row) {
            $tickets[$row['id']] = [
                'id' => $row['id'],
                'subject' => $row['subject'],
                'team' => $row['team'],
                'agent' => $row['agent'],
                'priority' => $row['priority'],
                'category_path' => $this->categoryPath($categories, $row['category_id']),
            ];
        }

        return $this->sortByPriority($tickets);
    }

    /**
     * @template T of array{priority: string}
     * @param array<array-key, T> $tickets
     * @return array<array-key, T>
     */
    public function sortByPriority(array $tickets): array
    {
        // TODO: Order tickets by the enum rank, preserving keys and tie order.
        throw new LogicException('TODO: TicketReport::sortByPriority');
    }
}
