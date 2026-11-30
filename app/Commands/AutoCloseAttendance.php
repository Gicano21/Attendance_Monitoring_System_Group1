<?php

namespace App\Commands;

use App\Services\AttendanceTimeInService;
use App\Services\AttendanceMonitorService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use DateTimeImmutable;
use RuntimeException;

class AutoCloseAttendance extends BaseCommand
{
    private const POLL_INTERVAL_SECONDS = 5;
    private const MONITOR_DURATION_SECONDS = 55;

    protected $group = 'Attendance';
    protected $name = 'attendance:auto-close';
    protected $description = 'Monitor active schedules and time in on-campus participants for one minute.';

    public function run(array $params)
    {
        $lock = fopen(WRITEPATH . 'attendance-auto-time-in.lock', 'c');
        if ($lock === false) {
            throw new RuntimeException('Unable to open the attendance monitor lock file.');
        }

        if (!flock($lock, LOCK_EX | LOCK_NB)) {
            fclose($lock);
            CLI::write('Attendance monitor is already running; skipping this launch.');
            return;
        }

        $timeInService = new AttendanceTimeInService(db_connect());
        $monitorState = new AttendanceMonitorService($timeInService);
        $stopAt = microtime(true) + self::MONITOR_DURATION_SECONDS;
        $recordedTotal = 0;

        try {
            do {
                $at = new DateTimeImmutable();
                $recorded = $timeInService->recordCampusParticipants($at);
                $monitorState->markChecked($at);
                $recordedTotal += $recorded;

                if ($recorded > 0) {
                    CLI::write("Recorded {$recorded} attendance time-in(s).");
                }

                $remaining = $stopAt - microtime(true);
                if ($remaining > 0) {
                    usleep((int) (min(self::POLL_INTERVAL_SECONDS, $remaining) * 1_000_000));
                }
            } while (microtime(true) < $stopAt);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }

        CLI::write("Attendance monitor finished. Recorded {$recordedTotal} time-in(s).");
    }
}
