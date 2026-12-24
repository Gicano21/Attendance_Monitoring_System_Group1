<?php

use App\Controllers\PortalController;
use App\Controllers\StudentAttendance;
use CodeIgniter\Test\CIUnitTestCase;

require_once APPPATH . 'Controllers' . DIRECTORY_SEPARATOR . 'PortalController.php';

/**
 * @internal
 */
final class PortalPageViewContractTest extends CIUnitTestCase
{
    public function testEachDestinationViewRendersWithTheControllerDataContract(): void
    {
        $controller = (new ReflectionClass(StudentAttendance::class))->newInstanceWithoutConstructor();
        $method = new ReflectionMethod(PortalController::class, 'dashboardViewData');
        $method->setAccessible(true);

        $cases = [
            ['admin', 'attendance', 'pages/admin/attendance'],
            ['admin', 'students', 'pages/admin/students'],
            ['admin', 'instructors', 'pages/admin/instructors'],
            ['admin', 'programs', 'pages/admin/programs'],
            ['admin', 'courses', 'pages/admin/courses'],
            ['instructor', 'attendance', 'pages/instructor/attendance'],
            ['instructor', 'students', 'pages/instructor/students'],
            ['instructor', 'schedules', 'pages/instructor/schedules'],
            ['student', 'attendance', 'pages/student/attendance'],
            ['admin', 'authentication', 'pages/admin/authentication'],
            ['instructor', 'authentication', 'pages/instructor/authentication'],
            ['student', 'authentication', 'pages/student/authentication'],
            ['admin', 'edit', 'pages/admin/students'],
            ['instructor', 'edit', 'pages/instructor/students'],
        ];

        foreach ($cases as [$role, $page, $view]) {
            $data = $method->invoke($controller, $role, $page, ucfirst($page));
            session()->set(['role' => $role, 'user_id' => 1, 'display_name' => 'Test User']);

            if ($page === 'students' || $page === 'programs' || $page === 'courses' || $page === 'instructors') {
                $resource = $page;
                $data['resource'] = $resource;
                $data['columns'] = $resource === 'students' || $resource === 'instructors'
                    ? ['first_name', 'last_name']
                    : [$resource === 'programs' ? 'program' : 'course'];
                $data['labels'] = array_combine($data['columns'], $data['columns']);
                $data['lookup'] = [
                    'programs' => [],
                    'courses' => $role === 'admin' && $page === 'students'
                        ? [['course_id' => 3, 'course_acronym' => 'CS101', 'course' => 'Programming']]
                        : [],
                    'years' => [],
                    'school_years' => [],
                    'semesters' => [],
                    'sections' => [],
                    'instructors' => [],
                    'levels' => [],
                ];
            }

            if ($page === 'edit') {
                $data['resource'] = 'students';
                $data['columns'] = ['first_name', 'last_name'];
                $data['labels'] = ['first_name' => 'First name', 'last_name' => 'Last name'];
                $data['record'] = ['student_id' => 1, 'first_name' => 'Test', 'last_name' => 'User'];
                if ($role === 'admin') {
                    $data['lookup'] = [
                        'programs' => [['program_id' => 1, 'program_acronym' => 'BSIT', 'program' => 'IT']],
                        'courses' => [['course_id' => 3, 'course_acronym' => 'CS101', 'course' => 'Programming']],
                        'years' => [['year_id' => 1, 'year' => '1st Year']],
                        'school_years' => [['school_year_id' => 1, 'year' => '2025-2026']],
                        'semesters' => [['semester_id' => 1, 'semester' => '1st Semester']],
                        'sections' => [['sections_id' => 'A', 'section' => 'Section A']],
                    ];
                    $data['enrolments'] = [[
                        'course_id' => 3,
                        'program_id' => 1,
                        'year_id' => 1,
                        'school_year_id' => 1,
                        'semester_id' => 1,
                        'section_id' => 'A',
                    ]];
                }
            }

            if ($role === 'instructor' && $page === 'schedules') {
                $data['assignments'] = [[
                    'faculty_id' => 1,
                    'program_id' => 1,
                    'course_id' => 1,
                    'year_id' => 1,
                    'semester_id' => 1,
                    'section_id' => 'A',
                    'program_acronym' => 'TEST',
                    'course_acronym' => 'TST101',
                ]];
            }
            if ($role === 'instructor' && $page === 'attendance') {
                $data['rows'] = [[
                    'schedule_id' => 1,
                    'day_of_week' => 6,
                    'schedule_date' => '2026-12-12',
                    'starts_at' => '13:00:00',
                    'ends_at' => '14:00:00',
                    'program_acronym' => 'BSIT',
                    'course_acronym' => 'IT',
                ]];
                $data['recordsTitle'] = 'Your students\' attendance';
                $data['recordsDescription'] = 'Student scans are limited to students enrolled in your scheduled program and course. Your own scans are included.';
                $data['records'] = [[
                    'participant_role' => 'student',
                    'participant_id' => 9,
                    'student_first_name' => 'Student',
                    'student_last_name' => 'Example',
                    'program_acronym' => 'TEST',
                    'course_acronym' => 'TST101',
                    'direction' => 'IN',
                    'scanned_at' => '2026-12-01 09:00:00',
                ]];
            }

            $html = view($view, $data);
            $this->assertIsString($html);
            $this->assertStringContainsString(ucfirst($page), $html);
            if ($role === 'admin' && in_array($page, ['students', 'instructors', 'programs', 'courses'], true)) {
                $this->assertStringContainsString('data-dialog-open=', $html);
                $this->assertStringContainsString('<dialog ', $html);
                $this->assertStringContainsString('class="resource-dialog"', $html);
                $this->assertStringContainsString('dialog-eyebrow', $html);
                $this->assertStringContainsString('data-dialog-close', $html);
                $this->assertStringContainsString('resource-list-panel', $html);
            }
            if ($role === 'admin' && $page === 'students') {
                $this->assertStringContainsString('type="checkbox" name="course_ids[]"', $html);
                $this->assertStringContainsString('CS101', $html);
            }
            if ($role === 'admin' && $page === 'edit') {
                $this->assertStringContainsString('type="checkbox" name="course_ids[]" value="3" checked', $html);
                $this->assertStringContainsString('selected>2025-2026</option>', $html);
            }
            if ($role === 'instructor' && $page === 'students') {
                $this->assertStringContainsString('already enrolled in your assigned Program, Course, Year Level, Semester, and Section', $html);
                $this->assertStringNotContainsString('Add student to your class roster', $html);
            }
            if ($role === 'instructor' && $page === 'schedules') {
                $this->assertStringContainsString('Class Day', $html);
                foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day) {
                    $this->assertStringContainsString('>' . $day . '</option>', $html);
                }
                $this->assertStringNotContainsString('Class date', $html);
            }
            if ($role === 'instructor' && $page === 'attendance') {
                $this->assertStringContainsString('Your students\' attendance', $html);
                $this->assertStringContainsString('Student Example', $html);
                $this->assertStringNotContainsString('Student #9', $html);
                $this->assertStringContainsString('attendance-window-grid', $html);
                $this->assertStringContainsString('View dates', $html);
            }
        }
    }

    public function testAttendanceAndDeletedRecordViewsIncludeNavigationContract(): void
    {
        $controller = (new ReflectionClass(StudentAttendance::class))->newInstanceWithoutConstructor();
        $roleMethod = new ReflectionMethod(PortalController::class, 'authenticatedRole');
        $accountMethod = new ReflectionMethod(PortalController::class, 'authenticatedAccountId');

        $this->assertTrue($roleMethod->isProtected());
        $this->assertTrue($accountMethod->isProtected());

        $navbar = file_get_contents(APPPATH . 'Views/partials/navbar.php');
        $this->assertStringContainsString('site_url(\'myadmin/deleted-records\')', $navbar);
        $this->assertStringContainsString('site_url(\'myadmin/audit-log\')', $navbar);
        $this->assertStringNotContainsString('<details class="deleted-records-nav">', $navbar);

        $auditLog = file_get_contents(APPPATH . 'Views/pages/admin/audit-log.php');
        $this->assertStringContainsString('Login lockouts', $auditLog);
        $this->assertStringContainsString('Restore password', $auditLog);
        $this->assertStringContainsString('audit-log/authentication/', $auditLog);

        $auditRoutes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertStringContainsString('audit-log/authentication/(:num)/restore', $auditRoutes);

        $auditMigration = file_get_contents(APPPATH . 'Database/Migrations/2026-12-20-000001_AddAuthenticationRollbackToAuditLog.php');
        $this->assertStringContainsString('previous_password_hash', $auditMigration);
        $this->assertStringContainsString('restored_at', $auditMigration);

        $studentCss = file_get_contents(FCPATH . 'css/style.css');
        $this->assertStringContainsString('.student-profile-panel .student-profile-grid', $studentCss);

        $portalController = file_get_contents(APPPATH . 'Controllers/PortalController.php');
        $this->assertStringContainsString('$db->transStart()', $portalController);
        $this->assertStringContainsString('$db->transRollback()', $portalController);
        $this->assertStringContainsString('login_lockdown', $portalController);

        $dates = file_get_contents(APPPATH . 'Views/pages/instructor/attendance-dates.php');
        $students = file_get_contents(APPPATH . 'Views/pages/instructor/attendance-students.php');
        $studentAttendance = file_get_contents(APPPATH . 'Views/pages/student/attendance.php');
        $this->assertStringContainsString('aria-label="Attendance date pages"', $dates);
        $this->assertStringContainsString('aria-label="Student attendance pages"', $students);
        $this->assertStringContainsString('Select a date to view the students who attended this schedule.', $dates);
        $this->assertStringContainsString('No students attended this schedule on the selected date.', $students);
        $this->assertStringContainsString('Student information', $studentAttendance);
        $this->assertStringContainsString('Verify that this account belongs to you.', $studentAttendance);
        $this->assertStringContainsString('Student ID', $studentAttendance);
        $this->assertStringContainsString('Year level', $studentAttendance);
        $this->assertStringContainsString('Courses', $studentAttendance);
    }

    public function testAdminInstructorEditPageIncludesRelatedAssignments(): void
    {
        $controller = (new ReflectionClass(StudentAttendance::class))->newInstanceWithoutConstructor();
        $method = new ReflectionMethod(PortalController::class, 'dashboardViewData');
        $method->setAccessible(true);
        $data = $method->invoke($controller, 'admin', 'edit', 'Edit Instructor');
        $data['resource'] = 'instructors';
        $data['columns'] = ['first_name', 'last_name'];
        $data['labels'] = ['first_name' => 'First name', 'last_name' => 'Last name'];
        $data['record'] = [
            'instructor_id' => 7,
            'first_name' => 'Test',
            'last_name' => 'Instructor',
        ];
        $data['lookup'] = [
            'programs' => [['program_id' => 1, 'program_acronym' => 'BSIT', 'program' => 'IT']],
            'courses' => [['course_id' => 3, 'course_acronym' => 'CS101', 'course' => 'Programming']],
            'levels' => [['instructor_level_id' => 1, 'instructor_level' => 'Instructor I']],
            'instructors' => [['instructor_id' => 7, 'first_name' => 'Test', 'last_name' => 'Instructor']],
            'years' => [['year_id' => 1, 'year' => '1st Year']],
            'semesters' => [['semester_id' => 1, 'semester' => '1st Semester']],
            'sections' => [['sections_id' => 'A', 'section' => 'Section A']],
        ];
        $data['assignments'] = [[
            'faculty_id' => 11,
            'first_name' => 'Test',
            'last_name' => 'Instructor',
            'instructor_level' => 'Instructor I',
            'program_acronym' => 'BSIT',
            'course_acronym' => 'CS101',
            'year' => '1st Year',
            'semester' => '1st Semester',
            'section' => 'Section A',
        ]];
        session()->set(['role' => 'admin', 'user_id' => 1, 'display_name' => 'Administrator']);

        $html = view('pages/admin/instructors', $data);

        $this->assertStringContainsString('Program/Course assignments', $html);
        $this->assertStringContainsString('name="return_to" value="edit"', $html);
        $this->assertStringContainsString('CS101', $html);
    }
}
