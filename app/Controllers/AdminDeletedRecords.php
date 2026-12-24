<?php

namespace App\Controllers;

class AdminDeletedRecords extends PortalController
{
    private const RESOURCES = [
        'instructors' => [
            'table' => 'instructors',
            'primary' => 'instructor_id',
            'label' => 'Instructors',
            'columns' => ['instructor_id', 'last_name', 'first_name', 'gender', 'deleted_at'],
            'headings' => ['ID', 'Last name', 'First name', 'Gender', 'Deleted at'],
        ],
        'students' => [
            'table' => 'students',
            'primary' => 'student_id',
            'label' => 'Students',
            'columns' => ['student_id', 'last_name', 'first_name', 'gender', 'deleted_at'],
            'headings' => ['ID', 'Last name', 'First name', 'Gender', 'Deleted at'],
        ],
        'programs' => [
            'table' => 'programs',
            'primary' => 'program_id',
            'label' => 'Programs',
            'columns' => ['program_id', 'program_acronym', 'program', 'deleted_at'],
            'headings' => ['ID', 'Code', 'Program', 'Deleted at'],
        ],
        'courses' => [
            'table' => 'courses',
            'primary' => 'course_id',
            'label' => 'Courses',
            'columns' => ['course_id', 'course_acronym', 'course', 'deleted_at'],
            'headings' => ['ID', 'Code', 'Course', 'Deleted at'],
        ],
    ];

    public function index()
    {
        return $this->overview(null);
    }

    public function show(string $resource)
    {
        if (!isset(self::RESOURCES[$resource])) {
            return redirect()->to('myadmin/deleted-records');
        }
        return $this->overview($resource);
    }

    private function overview(?string $selectedResource)
    {
        if ($this->authenticatedRole() !== 'admin') {
            return redirect()->to('/');
        }

        $db = db_connect();
        $counts = [];
        $rows = [];
        foreach (self::RESOURCES as $resource => $config) {
            $counts[$resource] = 0;
            if ($db->tableExists($config['table']) && $db->fieldExists('deleted_at', $config['table'])) {
                $counts[$resource] = $db->table($config['table'])
                    ->where('deleted_at IS NOT NULL')
                    ->countAllResults();
            }
        }

        if ($selectedResource !== null && $db->tableExists(self::RESOURCES[$selectedResource]['table'])
            && $db->fieldExists('deleted_at', self::RESOURCES[$selectedResource]['table'])) {
            $config = self::RESOURCES[$selectedResource];
            $rows = $db->table($config['table'])
                ->where('deleted_at IS NOT NULL')
                ->orderBy('deleted_at', 'DESC')
                ->get()
                ->getResultArray();
        }

        return view('pages/admin/deleted-records', [
            'role' => 'admin',
            'page' => 'deleted-records',
            'title' => 'Deleted Records',
            'resources' => self::RESOURCES,
            'counts' => $counts,
            'selectedResource' => $selectedResource,
            'rows' => $rows,
        ]);
    }
}
