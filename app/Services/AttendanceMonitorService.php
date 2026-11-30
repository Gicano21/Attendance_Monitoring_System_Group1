<?php

namespace App\Services;

use DateTimeImmutable;
use RuntimeException;

class AttendanceMonitorService
{
    private const MINIMUM_INTERVAL_SECONDS = 60;
    private const LOCK_FILENAME = 'attendance-auto-time-in.lock';
    private const LAST_CHECK_FILENAME = 'attendance-auto-time-in.last-check';

    private string $lockPath;
    private string $lastCheckPath;

    public function __construct(
        private AttendanceTimeInService $timeInService,
        ?string $stateDirectory = null
    ) {
        $stateDirectory ??= WRITEPATH;
        $stateDirectory = rtrim($stateDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $this->lockPath = $stateDirectory . self::LOCK_FILENAME;
        $this->lastCheckPath = $stateDirectory . self::LAST_CHECK_FILENAME;
    }

    public static function isCheckDue(?DateTimeImmutable $at = null): bool
    {
        $at ??= new DateTimeImmutable();

        return self::isCheckDueAt(
            WRITEPATH . self::LAST_CHECK_FILENAME,
            $at
        );
    }

    public function runIfDue(?DateTimeImmutable $at = null): ?int
    {
        $at ??= new DateTimeImmutable();
        if (!$this->isDue($at)) {
            return null;
        }

        $lock = fopen($this->lockPath, 'c');
        if ($lock === false) {
            throw new RuntimeException('Unable to open the attendance monitor lock file.');
        }

        $locked = false;
        try {
            $locked = flock($lock, LOCK_EX | LOCK_NB);
            if (!$locked || !$this->isDue($at)) {
                return null;
            }

            $recorded = $this->timeInService->recordCampusParticipants($at);
            $this->markChecked($at);

            return $recorded;
        } finally {
            if ($locked) {
                flock($lock, LOCK_UN);
            }
            fclose($lock);
        }
    }

    public function markChecked(DateTimeImmutable $at): void
    {
        if (!touch($this->lastCheckPath, $at->getTimestamp())) {
            throw new RuntimeException('Unable to update the attendance monitor check time.');
        }
    }

    private function isDue(DateTimeImmutable $at): bool
    {
        return self::isCheckDueAt($this->lastCheckPath, $at);
    }

    private static function isCheckDueAt(string $lastCheckPath, DateTimeImmutable $at): bool
    {
        clearstatcache(true, $lastCheckPath);
        if (!is_file($lastCheckPath)) {
            return true;
        }

        $lastCheck = filemtime($lastCheckPath);
        if ($lastCheck === false) {
            throw new RuntimeException('Unable to read the attendance monitor check time.');
        }

        return $at->getTimestamp() - $lastCheck >= self::MINIMUM_INTERVAL_SECONDS;
    }
}
