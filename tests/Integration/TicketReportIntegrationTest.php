<?php

declare(strict_types=1);

use App\Persistence\Database;
use App\Persistence\TicketRepository;
use App\Ticket\TicketReport;
use PHPUnit\Framework\TestCase;

final class TicketReportIntegrationTest extends TestCase
{
    public function testRepositoryKeepsTicketsWithoutAnAgentButExcludesThoseWithoutATeam(): void
    {
        $rows = (new TicketRepository(Database::connect()))->fetchAll();

        self::assertSame([101, 102, 103, 105, 106], array_column($rows, 'id'));
        self::assertEquals([
            ['id' => 101, 'subject' => 'Change plan', 'team' => 'Billing', 'agent' => null, 'category_id' => 21, 'priority' => 'normal'],
            ['id' => 102, 'subject' => 'Access denied', 'team' => 'Operations', 'agent' => 'Alex', 'category_id' => 13, 'priority' => 'high'],
            ['id' => 103, 'subject' => 'Invoice copy', 'team' => 'Billing', 'agent' => 'Sam', 'category_id' => 21, 'priority' => 'low'],
            ['id' => 105, 'subject' => 'Reset password', 'team' => 'Operations', 'agent' => null, 'category_id' => 12, 'priority' => 'high'],
            ['id' => 106, 'subject' => 'Billing question', 'team' => 'Billing', 'agent' => 'Alex', 'category_id' => 20, 'priority' => 'normal'],
        ], $rows);
        self::assertNull($rows[0]['agent']);
        self::assertNull($rows[3]['agent']);
    }

    public function testBuildsReportFromRealMysqlRows(): void
    {
        $rows = (new TicketRepository(Database::connect()))->fetchAll();
        $categories = require dirname(__DIR__, 2).'/config/categories.php';

        $report = (new TicketReport())->build($rows, $categories);

        self::assertSame([102, 105, 101, 106, 103], array_keys($report));
        self::assertEquals([
            'id' => 102,
            'subject' => 'Access denied',
            'team' => 'Operations',
            'agent' => 'Alex',
            'priority' => 'high',
            'category_path' => 'Product > Accounts > Permissions',
        ], $report[102]);
        self::assertSame('Billing', $report[106]['category_path']);
        self::assertSame('Billing > Invoices', $report[101]['category_path']);
        self::assertNull($report[105]['agent']);
    }
}
