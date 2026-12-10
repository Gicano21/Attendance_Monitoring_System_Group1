<?php

use App\Services\AttendanceTimeInService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AttendanceTimeInServiceTest extends CIUnitTestCase
{
    private BaseConnection $portalDb;

    protected function setUp(): void
    {
        parent::setUp();
        $this->portalDb = \Config\Database::connect('tests');
        $this->dropTables();

        $this->createTable('students', [
            'student_id' => ['type' => 'INT', 'constraint' => 10],
            'in_campus' => ['type' => 'BOOLEAN'],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ], 'student_id');
        $this->createTable('instructors', [
            'instructor_id' => ['type' => 'INT', 'constraint' => 10],
            'in_campus' => ['type' => 'BOOLEAN'],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ], 'instructor_id');
        $this->createTable('faculty', [
            'faculty_id' => ['type' => 'INT', 'constraint' => 10],
            'instructor_id' => ['type' => 'INT', 'constraint' => 10],
        ], 'faculty_id');
        $this->createTable('attendance_schedules', [
            'schedule_id' => ['type' => 'INT', 'constraint' => 10, 'auto_increment' => true],
            'faculty_id' => ['type' => 'INT', 'constraint' => 10],
            'program_id' => ['type' => 'INT', 'constraint' => 5],
            'course_id' => ['type' => 'INT', 'constraint' => 5],
            'schedule_date' => ['type' => 'DATE'],
            'day_of_week' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true],
            'starts_at' => ['type' => 'TIME'],
            'ends_at' => ['type' => 'TIME'],
            'created_at' => ['type' => 'DATETIME'],
        ], 'schedule_id');
        $this->createTable('enrolments', [
            'enrolment_id' => ['type' => 'INT', 'constraint' => 10],
            'student_id' => ['type' => 'INT', 'constraint' => 10],
            'program_id' => ['type' => 'INT', 'constraint' => 5],
            'assigned_course_id' => ['type' => 'INT', 'constraint' => 10],
        ], 'enrolment_id');
        $this->createTable('courses_assignment', [
            'assigned_course_id' => ['type' => 'INT', 'constraint' => 10],
            'course_id' => ['type' => 'INT', 'constraint' => 5],
            'role' => ['type' => 'VARCHAR', 'constraint' => 12],
        ], 'assigned_course_id');
        $this->createTable('attendance_records', [
            'attendance_record_id' => ['type' => 'INT', 'constraint' => 10, 'auto_increment' => true],
            'participant_role' => ['type' => 'VARCHAR', 'constraint' => 12],
            'participant_id' => ['type' => 'INT', 'constraint' => 10],
            'schedule_id' => ['type' => 'INT', 'constraint' => 10],
            'direction' => ['type' => 'VARCHAR', 'constraint' => 3],
            'scanned_at' => ['type' => 'DATETIME'],
        ], 'attendance_record_id');

        $this->portalDb->table('students')->insert([
            'student_id' => 1,
            'in_campus' => true,
        ]);
        $this->portalDb->table('instructors')->insert([
            'instructor_id' => 1,
            'in_campus' => true,
        ]);
        $this->portalDb->table('faculty')->insert([
            'faculty_id' => 1,
            'instructor_id' => 1,
        ]);
        $this->portalDb->table('attendance_schedules')->insert([
            'schedule_id' => 1,
            'faculty_id' => 1,
            'program_id' => 1,
            'course_id' => 1,
            'schedule_date' => '2026-03-02',
            'day_of_week' => 1,
            'starts_at' => '09:00:00',
            'ends_at' => '10:00:00',
            'created_at' => '2026-03-01 08:00:00',
        ]);
        $this->portalDb->table('enrolments')->insert([
            'enrolment_id' => 1,
            'student_id' => 1,
            'program_id' => 1,
            'assigned_course_id' => 1,
        ]);
        $this->portalDb->table('courses_assignment')->insert([
            'assigned_course_id' => 1,
            'course_id' => 1,
            'role' => 'student',
        ]);
    }

    protected function tearDown(): void
    {
        $this->dropTables();
        parent::tearDown();
    }

    public function testRecordsOneTimeInForStudentsAndInstructorsOnCampus(): void
    {
        $timeIn = new AttendanceTimeInService($this->portalDb);
        $at = new DateTimeImmutable('2026-03-02 09:30:00');

        $this->assertSame(2, $timeIn->recordCampusParticipants($at));
        $this->assertSame(0, $timeIn->recordCampusParticipants($at));
        $this->assertSame(2, $this->portalDb->table('attendance_records')->countAllResults());
        $this->assertSame(
            0,
            $this->portalDb->table('attendance_records')->where('direction', 'OUT')->countAllResults()
        );
        $this->assertSame(
            2,
            $this->portalDb->table('attendance_records')->where('direction', 'IN')->countAllResults()
        );
        $this->assertSame(
            1,
            (int) $this->portalDb->table('students')->where('student_id', 1)->get()->getRowArray()['in_campus']
        );
        $this->assertSame(
            1,
            (int) $this->portalDb->table('instructors')->where('instructor_id', 1)->get()->getRowArray()['in_campus']
        );
    }

    public function testCampusParticipantIsTimedInWhenScheduleBecomesActive(): void
    {
        $timeIn = new AttendanceTimeInService($this->portalDb);

        $this->assertSame(
            0,
            $timeIn->recordActiveForParticipant('student', 1, new DateTimeImmutable('2026-03-02 08:59:00'))
        );
        $this->assertSame(
            1,
            $timeIn->recordActiveForParticipant('student', 1, new DateTimeImmutable('2026-03-02 09:00:00'))
        );
        $this->assertSame(
            1,
            $timeIn->recordActiveForParticipant('instructor', 1, new DateTimeImmutable('2026-03-02 09:00:00'))
        );
        $this->assertSame(
            2,
            $this->portalDb->table('attendance_records')
                ->where('direction', 'IN')
                ->countAllResults()
        );
    }

    public function testRecurringScheduleAllowsSeparateTimeInsOnLaterWeeksAndDifferentSchedules(): void
    {
        $this->portalDb->table('attendance_schedules')->insert([
            'schedule_id' => 2,
            'faculty_id' => 1,
            'program_id' => 1,
            'course_id' => 1,
            'schedule_date' => '2026-03-02',
            'day_of_week' => 1,
            'starts_at' => '11:00:00',
            'ends_at' => '12:00:00',
            'created_at' => '2026-03-01 08:00:00',
        ]);

        $timeIn = new AttendanceTimeInService($this->portalDb);

        $this->assertSame(
            2,
            $timeIn->recordActiveForParticipant('student', 1, new DateTimeImmutable('2026-03-02 09:30:00'))
            + $timeIn->recordActiveForParticipant('student', 1, new DateTimeImmutable('2026-03-02 11:30:00'))
        );
        $this->assertSame(
            2,
            $timeIn->recordActiveForParticipant('student', 1, new DateTimeImmutable('2026-03-09 09:30:00'))
            + $timeIn->recordActiveForParticipant('student', 1, new DateTimeImmutable('2026-03-09 11:30:00'))
        );

        $this->assertSame(
            4,
            $this->portalDb->table('attendance_records')
                ->where('participant_role', 'student')
                ->where('participant_id', 1)
                ->where('direction', 'IN')
                ->countAllResults()
        );
    }

    private function createTable(string $name, array $fields, string $primaryKey): void
    {
        $forge = \Config\Database::forge('tests');
        $forge->addField($fields);
        $forge->addKey($primaryKey, true);
        $forge->createTable($name);
    }

    private function dropTables(): void
    {
        $forge = \Config\Database::forge('tests');
        foreach ([
            'attendance_records',
            'courses_assignment',
            'enrolments',
            'attendance_schedules',
            'faculty',
            'instructors',
            'students',
        ] as $table) {
            $forge->dropTable($table, true);
        }
    }
}
