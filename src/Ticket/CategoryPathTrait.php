<?php

declare(strict_types=1);

namespace App\Ticket;

use LogicException;

trait CategoryPathTrait
{
    protected function categoryPath(array $categories, int $id): string
    {
        // TODO: Find the category path recursively.
        throw new LogicException('TODO: CategoryPathTrait::categoryPath');
    }
}
