<?php

namespace App\Controllers;

class InstructorAttendance extends PortalController
{
    public function index()
    {
        return $this->dashboardForRole('instructor', 'attendance');
    }

    public function dates(int $scheduleId)
    {
        if ($this->authenticatedRole() !== 'instructor') {
            return redirect()->to('/');
        }

        $instructorId = $this->authenticatedAccountId();
        $schedule = db_connect()->table('attendance_schedules s')
            ->select('s.*, p.program_acronym, c.course_acronym')
            ->join('faculty f', 'f.faculty_id = s.faculty_id')
            ->join('programs p', 'p.program_id = s.program_id')
            ->join('courses c', 'c.course_id = s.course_id')
            ->where('s.schedule_id', $scheduleId)
            ->where('f.instructor_id', $instructorId)
            ->get()
            ->getRowArray();

        if ($schedule === null) {
            return redirect()->to('instructor/attendance')->with('error', 'The selected attendance window was not found.');
        }

        $records = db_connect()->table('attendance_records r')
            ->select('r.scanned_at')
            ->where('r.schedule_id', $scheduleId)
            ->where('r.participant_role', 'student')
            ->where('r.direction', 'IN')
            ->orderBy('r.scanned_at', 'DESC')
            ->get()
            ->getResultArray();

        $dates = [];
        foreach ($records as $record) {
            $date = substr((string) $record['scanned_at'], 0, 10);
            if ($date !== '' && !isset($dates[$date])) {
                $dates[$date] = ['attendance_date' => $date, 'student_count' => 0];
            }
        }

        if ($dates !== []) {
            $counts = db_connect()->table('attendance_records r')
                ->select('r.scanned_at, r.participant_id')
                ->where('r.schedule_id', $scheduleId)
                ->where('r.participant_role', 'student')
                ->where('r.direction', 'IN')
                ->orderBy('r.scanned_at', 'ASC')
                ->get()
                ->getResultArray();
            $seenStudents = [];
            foreach ($counts as $record) {
                $date = substr((string) $record['scanned_at'], 0, 10);
                $studentId = (int) $record['participant_id'];
                $key = $date . ':' . $studentId;
                if (isset($dates[$date]) && !isset($seenStudents[$key])) {
                    $dates[$date]['student_count']++;
                    $seenStudents[$key] = true;
                }
            }
        }

        $dateRows = array_values($dates);
        $perPage = 20;
        $currentPage = max(1, (int) $this->request->getGet('page'));
        $total = count($dateRows);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $currentPage = min($currentPage, $lastPage);
        $dateRows = array_slice($dateRows, ($currentPage - 1) * $perPage, $perPage);

        return view('pages/instructor/attendance-dates', [
            'role' => 'instructor',
            'page' => 'attendance',
            'title' => 'Attendance Dates',
            'schedule' => $schedule,
            'dates' => $dateRows,
            'pagination' => [
                'currentPage' => $currentPage,
                'lastPage' => $lastPage,
                'total' => $total,
                'baseUrl' => site_url('instructor/attendance/windows/' . $scheduleId),
            ],
        ]);
    }

    public function students(int $scheduleId, string $attendanceDate)
    {
        if ($this->authenticatedRole() !== 'instructor') {
            return redirect()->to('/');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $attendanceDate)
            || !checkdate((int) substr($attendanceDate, 5, 2), (int) substr($attendanceDate, 8, 2), (int) substr($attendanceDate, 0, 4))) {
            return redirect()->to('instructor/attendance/windows/' . $scheduleId);
        }

        $instructorId = $this->authenticatedAccountId();
        $schedule = db_connect()->table('attendance_schedules s')
            ->select('s.*, p.program_acronym, c.course_acronym')
            ->join('faculty f', 'f.faculty_id = s.faculty_id')
            ->join('programs p', 'p.program_id = s.program_id')
            ->join('courses c', 'c.course_id = s.course_id')
            ->where('s.schedule_id', $scheduleId)
            ->where('f.instructor_id', $instructorId)
            ->get()
            ->getRowArray();

        if ($schedule === null) {
            return redirect()->to('instructor/attendance')->with('error', 'The selected attendance window was not found.');
        }

        $records = db_connect()->table('attendance_records r')
            ->select('r.participant_id, r.direction, r.scanned_at, st.first_name, st.last_name')
            ->join('students st', 'st.student_id = r.participant_id', 'left')
            ->where('r.schedule_id', $scheduleId)
            ->where('r.participant_role', 'student')
            ->where('r.direction', 'IN')
            ->where('DATE(r.scanned_at)', $attendanceDate)
            ->orderBy('r.scanned_at', 'ASC')
            ->get()
            ->getResultArray();

        $students = [];
        foreach ($records as $record) {
            $studentId = (int) $record['participant_id'];
            if (!isset($students[$studentId])) {
                $students[$studentId] = $record;
            }
        }

        $studentRows = array_values($students);
        $perPage = 20;
        $currentPage = max(1, (int) $this->request->getGet('page'));
        $total = count($studentRows);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $currentPage = min($currentPage, $lastPage);
        $studentRows = array_slice($studentRows, ($currentPage - 1) * $perPage, $perPage);

        return view('pages/instructor/attendance-students', [
            'role' => 'instructor',
            'page' => 'attendance',
            'title' => 'Students Attendance',
            'schedule' => $schedule,
            'attendanceDate' => $attendanceDate,
            'students' => $studentRows,
            'pagination' => [
                'currentPage' => $currentPage,
                'lastPage' => $lastPage,
                'total' => $total,
                'baseUrl' => site_url('instructor/attendance/windows/' . $scheduleId . '/' . $attendanceDate),
            ],
        ]);
    }
}
