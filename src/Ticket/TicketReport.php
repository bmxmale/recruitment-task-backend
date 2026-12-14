<?php

declare(strict_types=1);

namespace App\Ticket;

use DomainException;

final class TicketReport
{
    use TicketReferenceTrait;

    /**
     * @param list<array{id: int, subject: string, team: string, agent: ?string, category_id: int, priority: string}> $rows
     * @param array<int, string> $categoryPaths
     * @return array<int, array{id: int, reference: string, subject: string, team: string, agent: ?string, priority: string, response_time_hours: int, category_path: string}>
     */
    public function build(array $rows, array $categoryPaths): array
    {
        $tickets = [];

        foreach ($rows as $row) {
            $priority = Priority::from($row['priority']);
            $categoryId = $row['category_id'];

            $tickets[$row['id']] = [
                'id' => $row['id'],
                'reference' => $this->ticketReference($row['id']),
                'subject' => $row['subject'],
                'team' => $row['team'],
                'agent' => $row['agent'],
                'priority' => $priority->value,
                'response_time_hours' => $priority->responseTimeHours(),
                'category_path' => $categoryPaths[$categoryId] ?? throw new DomainException("Unknown category: {$categoryId}"),
            ];
        }

        return (new TicketSubjectSorter())->sort($tickets);
    }
}
