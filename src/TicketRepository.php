<?php

declare(strict_types=1);

namespace App;

use LogicException;
use PDO;

final class TicketRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return list<array{id: int, subject: string, team: string, agent: ?string, category_id: int, priority: string}>
     */
    public function fetchAll(): array
    {
        // TODO: Fetch the report rows with one SQL query.
        throw new LogicException('TODO: TicketRepository::fetchAll');
    }
}
