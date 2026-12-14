<?php

declare(strict_types=1);

use App\Ticket\TicketReport;
use PHPUnit\Framework\TestCase;

final class TicketReportTest extends TestCase
{
    public function testSortingPreservesKeysRecordsAndOriginalOrderWithinEachPriority(): void
    {
        $tickets = [
            'low-first' => ['priority' => 'low', 'subject' => 'First low'],
            42 => ['priority' => 'high', 'subject' => 'First high'],
            'normal' => ['priority' => 'normal', 'subject' => 'Normal'],
            7 => ['priority' => 'high', 'subject' => 'Second high'],
            'low-last' => ['priority' => 'low', 'subject' => 'Second low'],
        ];

        self::assertSame([
            42 => $tickets[42],
            7 => $tickets[7],
            'normal' => $tickets['normal'],
            'low-first' => $tickets['low-first'],
            'low-last' => $tickets['low-last'],
        ], (new TicketReport())->sortByPriority($tickets));
    }
}
