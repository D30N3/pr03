<?php
/** Общий трейт для задания 3 и вложенной композиции трейтов в задании 4. */
declare(strict_types=1);

namespace Pr03\Shared;

trait Loggable
{
    /** @var list<string> Журнал принадлежит конкретному объекту. */
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('d.m.Y H:i:s') . '] ' . $message;
    }

    /** @return list<string> */
    public function getLogs(): array
    {
        return $this->logs;
    }

    public function printLogs(): void
    {
        if ($this->logs === []) {
            echo 'Журнал пуст' . PHP_EOL;
            return;
        }

        foreach ($this->logs as $entry) {
            echo $entry . PHP_EOL;
        }
    }
}
