<?php

namespace App;

class Logger
{
    private array $logs = [];

    public function log(string $message, string $level = 'INFO'): void
    {
        $this->logs[] = [
            'message' => $message,
            'level' => $level,
            'timestamp' => time()
        ];
    }

    public function getLastMessage(): ?array
    {
        if (empty($this->logs)) {
            return null;
        }
        return end($this->logs);
    }

    // Опционально — для удобства тестирования
    public function getLogs(): array
    {
        return $this->logs;
    }
}