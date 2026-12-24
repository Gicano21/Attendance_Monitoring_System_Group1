<?php

namespace App\Controllers;

class StudentProfile extends PortalController
{
    public function index()
    {
        if ($this->authenticatedRole() !== 'student') {
            return redirect()->to('/');
        }

        $profile = $this->studentProfile($this->authenticatedAccountId());
        if ($profile === []) {
            return redirect()->to('student/attendance')->with('error', 'Your student profile could not be found.');
        }

        $data = $this->dashboardViewData('student', 'profile', 'Student Profile');
        $data['studentProfile'] = $profile;
        return view('pages/student/profile', $data);
    }
}
