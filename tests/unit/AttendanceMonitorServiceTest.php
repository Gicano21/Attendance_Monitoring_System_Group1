<?php

use App\Services\AttendanceMonitorService;
use App\Services\AttendanceTimeInService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AttendanceMonitorServiceTest extends CIUnitTestCase
{
    private string $stateDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->stateDirectory = sys_get_temp_dir()
            . DIRECTORY_SEPARATOR
            . 'attendance-monitor-'
            . bin2hex(random_bytes(8));

        mkdir($this->stateDirectory, 0700);
    }

    protected function tearDown(): void
    {
        foreach ([
            'attendance-auto-time-in.lock',
            'attendance-auto-time-in.last-check',
        ] as $file) {
            $path = $this->stateDirectory . DIRECTORY_SEPARATOR . $file;
            if (is_file($path)) {
                unlink($path);
            }
        }

        rmdir($this->stateDirectory);
        parent::tearDown();
    }

    public function testScansAtMostOncePerMinute(): void
    {
        $timeInService = $this->createMock(AttendanceTimeInService::class);
        $timeInService->expects($this->exactly(2))
            ->method('recordCampusParticipants')
            ->willReturnOnConsecutiveCalls(1, 0);

        $monitor = new AttendanceMonitorService($timeInService, $this->stateDirectory);
        $firstCheck = new DateTimeImmutable('@1796100000');

        $this->assertSame(1, $monitor->runIfDue($firstCheck));
        $this->assertNull($monitor->runIfDue($firstCheck->modify('+59 seconds')));
        $this->assertSame(0, $monitor->runIfDue($firstCheck->modify('+60 seconds')));
    }
}
