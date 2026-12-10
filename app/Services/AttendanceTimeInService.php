<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;

class AttendanceTimeInService
{
    public function __construct(private BaseConnection $db)
    {
    }

    public function recordActiveForParticipant(
        string $role,
        int $participantId,
        ?DateTimeImmutable $at = null
    ): int {
        $this->validateRole($role);
        $at ??= new DateTimeImmutable();
        $participant = $this->participant($role, $participantId);
        if ($participant === null || (int) $participant['in_campus'] !== 1) {
            return 0;
        }

        $schedules = $this->activeSchedulesForParticipant($role, $participantId, $at);
        return $this->recordSchedules($role, $participantId, $schedules, $at);
    }

    public function recordCampusParticipants(?DateTimeImmutable $at = null): int
    {
        $at ??= new DateTimeImmutable();
        $count = 0;

        foreach ($this->activeSchedules($at) as $schedule) {
            $instructors = $this->db->table('faculty f')
                ->select('i.instructor_id')
                ->join('instructors i', 'i.instructor_id = f.instructor_id')
                ->where('f.faculty_id', (int) $schedule['faculty_id'])
                ->where('i.in_campus', 1)
                ->where('i.deleted_at', null)
                ->get()
                ->getResultArray();

            foreach ($instructors as $instructor) {
                $count += $this->recordSchedules(
                    'instructor',
                    (int) $instructor['instructor_id'],
                    [$schedule],
                    $at
                );
            }

            $students = $this->db->table('enrolments e')
                ->select('e.student_id')
                ->join(
                    'courses_assignment ca',
                    'ca.assigned_course_id = e.assigned_course_id'
                )
                ->join('students st', 'st.student_id = e.student_id')
                ->where('e.program_id', (int) $schedule['program_id'])
                ->where('ca.course_id', (int) $schedule['course_id'])
                ->where('ca.role', 'student')
                ->where('st.in_campus', 1)
                ->where('st.deleted_at', null)
                ->get()
                ->getResultArray();

            foreach ($students as $student) {
                $count += $this->recordSchedules(
                    'student',
                    (int) $student['student_id'],
                    [$schedule],
                    $at
                );
            }
        }

        return $count;
    }

    private function participant(string $role, int $participantId): ?array
    {
        $table = $role === 'student' ? 'students' : 'instructors';
        $primaryKey = $role === 'student' ? 'student_id' : 'instructor_id';

        return $this->db->table($table)
            ->select($primaryKey . ', in_campus')
            ->where($primaryKey, $participantId)
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();
    }

    private function activeSchedulesForParticipant(
        string $role,
        int $participantId,
        DateTimeImmutable $at
    ): array {
        $builder = $this->activeSchedulesQuery($at);

        if ($role === 'instructor') {
            $builder
                ->join('faculty f', 'f.faculty_id = s.faculty_id')
                ->where('f.instructor_id', $participantId);
        } else {
            $builder
                ->join(
                    'courses_assignment ca',
                    'ca.course_id = s.course_id'
                )
                ->join(
                    'enrolments e',
                    'e.assigned_course_id = ca.assigned_course_id AND e.program_id = s.program_id'
                )
                ->where('ca.role', 'student')
                ->where('e.student_id', $participantId);
        }

        return $builder->get()->getResultArray();
    }

    private function activeSchedules(DateTimeImmutable $at): array
    {
        return $this->activeSchedulesQuery($at)
            ->get()
            ->getResultArray();
    }

    private function activeSchedulesQuery(DateTimeImmutable $at)
    {
        $today = $at->format('Y-m-d');

        return $this->db->table('attendance_schedules s')
            ->select('s.*')
            ->groupStart()
                ->groupStart()
                    ->where('s.day_of_week', (int) $at->format('N'))
                    ->where('s.schedule_date <=', $today)
                ->groupEnd()
                ->orGroupStart()
                    ->where('s.day_of_week', null)
                    ->where('s.schedule_date', $today)
                ->groupEnd()
            ->groupEnd()
            ->where('s.starts_at <=', $at->format('H:i:s'))
            ->where('s.ends_at >=', $at->format('H:i:s'))
            ->orderBy('s.starts_at', 'ASC');
    }

    private function recordSchedules(
        string $role,
        int $participantId,
        array $schedules,
        DateTimeImmutable $at
    ): int {
        $today = $at->format('Y-m-d');
        $created = 0;

        $this->db->transStart();
        foreach ($schedules as $schedule) {
            $occurrenceDate = $today;
            if ((int) $schedule['day_of_week'] === 0
                && !empty($schedule['schedule_date'])) {
                $occurrenceDate = (string) $schedule['schedule_date'];
            }
            $nextOccurrence = (new DateTimeImmutable(
                $occurrenceDate . ' 00:00:00'
            ))->modify('+1 day')->format('Y-m-d');

            $exists = $this->db->table('attendance_records')
                ->where('participant_role', $role)
                ->where('participant_id', $participantId)
                ->where('schedule_id', (int) $schedule['schedule_id'])
                ->where('direction', 'IN')
                ->where('scanned_at >=', $occurrenceDate . ' 00:00:00')
                ->where('scanned_at <', $nextOccurrence . ' 00:00:00')
                ->countAllResults();

            if ($exists > 0) {
                continue;
            }

            $this->db->table('attendance_records')->insert([
                'participant_role' => $role,
                'participant_id' => $participantId,
                'schedule_id' => (int) $schedule['schedule_id'],
                'direction' => 'IN',
                'scanned_at' => $at->format('Y-m-d H:i:s'),
            ]);
            $created++;
        }
        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            throw new RuntimeException(
                'Failed to record attendance time-in for ' . $role . ' #' . $participantId
            );
        }

        return $created;
    }

    private function validateRole(string $role): void
    {
        if (!in_array($role, ['student', 'instructor'], true)) {
            throw new InvalidArgumentException('Attendance role must be student or instructor.');
        }
    }
}
