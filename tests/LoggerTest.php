<?php
namespace App\Tests;

use App\Logger;
use PHPUnit\Framework\TestCase;

class LoggerTest extends TestCase
{
    private Logger $logger;

    protected function setUp(): void
    {
        $this->logger = new Logger();
    }

    public function testLogStoresMessageWithDefaultLevel(): void
    {
        $this->logger->log('Test message');
        $last = $this->logger->getLastMessage();

        $this->assertNotNull($last);
        $this->assertEquals('Test message', $last['message']);
        $this->assertEquals('INFO', $last['level']);
    }

    public function testLogStoresCustomLevel(): void
    {
        $this->logger->log('Error occurred', 'ERROR');
        $last = $this->logger->getLastMessage();

        $this->assertEquals('ERROR', $last['level']);
    }

    public function testGetLastMessageReturnsNullWhenNoLogs(): void
    {
        $last = $this->logger->getLastMessage();
        $this->assertNull($last);
    }

    public function testMultipleLogsAreStoredCorrectly(): void
    {
        $this->logger->log('First');
        $this->logger->log('Second', 'WARNING');

        $logs = $this->logger->getLogs();
        $this->assertCount(2, $logs);
        $this->assertEquals('First', $logs[0]['message']);
        $this->assertEquals('WARNING', $logs[1]['level']);
    }

    public function testTimestampIsSet(): void
    {
        $this->logger->log('Check time');
        $last = $this->logger->getLastMessage();

        $this->assertArrayHasKey('timestamp', $last);
        $this->assertIsInt($last['timestamp']);
        $this->assertGreaterThan(0, $last['timestamp']);
    }
}