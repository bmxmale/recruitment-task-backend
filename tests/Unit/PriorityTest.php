<?php

declare(strict_types=1);

use App\Ticket\Priority;
use PHPUnit\Framework\TestCase;

final class PriorityTest extends TestCase
{
    public function testPriorityValuesHaveBusinessOrdering(): void
    {
        self::assertEqualsCanonicalizing(['high', 'normal', 'low'], array_column(Priority::cases(), 'value'));
        self::assertGreaterThan(Priority::from('normal')->rank(), Priority::from('high')->rank());
        self::assertGreaterThan(Priority::from('low')->rank(), Priority::from('normal')->rank());
    }
}
