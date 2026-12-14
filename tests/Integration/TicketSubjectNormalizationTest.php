<?php

declare(strict_types=1);

use App\Persistence\Database;
use App\Persistence\TicketRepository;
use PHPUnit\Framework\TestCase;

final class TicketSubjectNormalizationTest extends TestCase
{
    public function testUpdatesOnlySubjectsInTheSelectedTeamAndCountsActualChanges(): void
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();

        try {
            $pdo->exec("INSERT INTO teams (id, name) VALUES (901, 'Normalization test')");
            $pdo->exec(<<<'SQL'
                INSERT INTO tickets (id, subject, team_id, agent_id, category_id, priority) VALUES
                    (901, '  ŻÓŁĆ: VPN-42!  ', 901, 100, 13, 'high'),
                    (902, 'MiXeD Case', 901, NULL, 12, 'normal'),
                    (903, 'already lowercase', 901, NULL, 12, 'low'),
                    (904, 'OTHER Team', 20, NULL, 21, 'normal'),
                    (905, 'NO Team', NULL, NULL, 12, 'high')
                SQL);
            $readTickets = static fn (): array => $pdo->query(<<<'SQL'
                SELECT id, subject, team_id, agent_id, category_id, priority
                FROM tickets
                WHERE id BETWEEN 901 AND 905
                ORDER BY id
                SQL)->fetchAll();
            $expected = $readTickets();
            $expected[0]['subject'] = '  żółć: vpn-42!  ';
            $expected[1]['subject'] = 'mixed case';
            $repository = new TicketRepository($pdo);

            self::assertSame(2, $repository->normalizeSubjectsForTeam(901));
            self::assertSame($expected, $readTickets());

            self::assertSame(0, $repository->normalizeSubjectsForTeam(901));
            self::assertSame(0, $repository->normalizeSubjectsForTeam(999));
            self::assertSame($expected, $readTickets());
        } finally {
            $pdo->rollBack();
        }
    }
}
