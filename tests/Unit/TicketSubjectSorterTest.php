<?php

declare(strict_types=1);

use App\Ticket\TicketSubjectSorter;
use PHPUnit\Framework\TestCase;

final class TicketSubjectSorterTest extends TestCase
{
    public function testSortsPolishSubjectsIgnoringCaseAndPreservesKeysAndTieOrder(): void
    {
        $tickets = [
            'last' => ['subject' => 'Żaba'],
            42 => ['subject' => 'ŁÓDŹ'],
            'accented' => ['subject' => 'Ącki'],
            7 => ['subject' => 'Lublin'],
            'tie' => ['subject' => 'łódź'],
            'unaccented' => ['subject' => 'Azyl'],
            18 => ['subject' => 'Źródło'],
            3 => ['subject' => 'Zupa'],
        ];

        self::assertSame([
            'unaccented' => $tickets['unaccented'],
            'accented' => $tickets['accented'],
            7 => $tickets[7],
            42 => $tickets[42],
            'tie' => $tickets['tie'],
            3 => $tickets[3],
            18 => $tickets[18],
            'last' => $tickets['last'],
        ], (new TicketSubjectSorter())->sort($tickets));
    }
}
