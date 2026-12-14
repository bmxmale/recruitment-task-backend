<?php

declare(strict_types=1);

use App\Ticket\TicketReferenceTrait;
use PHPUnit\Framework\TestCase;

final class TicketReferenceTest extends TestCase
{
    public function testFormatsShortAndLongIdsInAnotherConsumer(): void
    {
        $notification = new class {
            use TicketReferenceTrait;

            public function subject(int $ticketId): string
            {
                return 'Zgłoszenie '.$this->ticketReference($ticketId);
            }
        };

        self::assertSame('Zgłoszenie TKT-000042', $notification->subject(42));
        self::assertSame('Zgłoszenie TKT-1234567', $notification->subject(1234567));
    }
}
