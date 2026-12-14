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

        self::assertSame([101, 102, 103, 105, 106, 107, 108], array_column($rows, 'id'));
        self::assertEquals([
            ['id' => 101, 'subject' => 'Żądanie kopii faktury', 'team' => 'Rozliczenia', 'agent' => null, 'category_id' => 21, 'priority' => 'normal'],
            ['id' => 102, 'subject' => 'ŁĄCZE nie działa', 'team' => 'Wsparcie techniczne', 'agent' => 'Alicja Łuczak', 'category_id' => 13, 'priority' => 'high'],
            ['id' => 103, 'subject' => 'Źle naliczona opłata', 'team' => 'Rozliczenia', 'agent' => 'Michał Żak', 'category_id' => 21, 'priority' => 'low'],
            ['id' => 105, 'subject' => 'Lista kont do odblokowania', 'team' => 'Wsparcie techniczne', 'agent' => null, 'category_id' => 12, 'priority' => 'high'],
            ['id' => 106, 'subject' => 'Zmiana danych rozliczeniowych', 'team' => 'Rozliczenia', 'agent' => 'Alicja Łuczak', 'category_id' => 20, 'priority' => 'normal'],
            ['id' => 107, 'subject' => 'Cło naliczone błędnie', 'team' => 'Rozliczenia', 'agent' => 'Michał Żak', 'category_id' => 21, 'priority' => 'low'],
            ['id' => 108, 'subject' => 'Ćwiczenie procedury odzyskiwania dostępu', 'team' => 'Wsparcie techniczne', 'agent' => 'Alicja Łuczak', 'category_id' => 12, 'priority' => 'normal'],
        ], $rows);
        self::assertNull($rows[0]['agent']);
        self::assertNull($rows[3]['agent']);
    }

    public function testBuildsReportFromRealMysqlRows(): void
    {
        $rows = (new TicketRepository(Database::connect()))->fetchAll();
        $categoryPaths = require dirname(__DIR__, 2).'/config/category_paths.php';

        $report = (new TicketReport())->build($rows, $categoryPaths);

        self::assertSame([107, 108, 105, 102, 106, 103, 101], array_keys($report));
        self::assertEquals([
            'id' => 107,
            'reference' => 'TKT-000107',
            'subject' => 'Cło naliczone błędnie',
            'team' => 'Rozliczenia',
            'agent' => 'Michał Żak',
            'priority' => 'low',
            'response_time_hours' => 24,
            'category_path' => 'Rozliczenia > Faktury',
        ], $report[107]);
        self::assertSame('Rozliczenia', $report[106]['category_path']);
        self::assertSame('Produkt > Konta > Uprawnienia', $report[102]['category_path']);
        self::assertNull($report[105]['agent']);
    }
}
