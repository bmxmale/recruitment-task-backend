<?php

declare(strict_types=1);

use App\Ticket\Priority;
use PHPUnit\Framework\TestCase;

final class PriorityTest extends TestCase
{
    public function testPriorityValuesDetermineResponseTime(): void
    {
        self::assertEqualsCanonicalizing(['high', 'normal', 'low'], array_column(Priority::cases(), 'value'));
        self::assertSame(2, Priority::from('high')->responseTimeHours());
        self::assertSame(8, Priority::from('normal')->responseTimeHours());
        self::assertSame(24, Priority::from('low')->responseTimeHours());
    }
}
