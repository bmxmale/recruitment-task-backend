<?php

declare(strict_types=1);

namespace App\Command;

use Closure;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class ReportCommand extends Command
{
    /** @param Closure(): array $loadReport */
    public function __construct(private readonly Closure $loadReport)
    {
        parent::__construct('tickets:report');
        $this->setDescription('Print the ticket report as JSON.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // TODO: Handle Exception and other Throwable failures at this boundary.
        $report = ($this->loadReport)();
        $json = json_encode(array_values($report), JSON_THROW_ON_ERROR);
        $output->writeln($json, OutputInterface::OUTPUT_RAW);

        return self::SUCCESS;
    }
}
