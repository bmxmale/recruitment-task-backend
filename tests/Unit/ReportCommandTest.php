<?php

declare(strict_types=1);

use App\Command\ReportCommand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class ReportCommandTest extends TestCase
{
    public function testPrintsRawJsonListAndReturnsSuccess(): void
    {
        $ticket = ['id' => 42, 'subject' => '<info>Access denied</info>'];
        $tester = new CommandTester(new ReportCommand(static fn (): array => [42 => $ticket]));

        self::assertSame(Command::SUCCESS, $tester->execute([], ['capture_stderr_separately' => true]));
        self::assertSame([$ticket], json_decode($tester->getDisplay(), true, 512, JSON_THROW_ON_ERROR));
        self::assertSame('', $tester->getErrorOutput());
    }

    public static function failures(): iterable
    {
        yield 'exception from report' => [
            static fn (): array => throw new RuntimeException('Internal details'),
            'Report could not be generated.',
        ];
        yield 'exception from JSON encoding' => [
            static fn (): array => [['subject' => "\xFF"]],
            'Report could not be generated.',
        ];
        yield 'type error from report' => [
            static fn (): array => throw new TypeError('Internal details'),
            'Unexpected application error.',
        ];
    }

    #[DataProvider('failures')]
    public function testReportsFailureOnStderrWithoutLeakingDetails(Closure $loadReport, string $message): void
    {
        $tester = new CommandTester(new ReportCommand($loadReport));

        self::assertSame(Command::FAILURE, $tester->execute([], ['capture_stderr_separately' => true]));
        self::assertSame('', $tester->getDisplay());
        self::assertSame($message.PHP_EOL, $tester->getErrorOutput());
    }
}
