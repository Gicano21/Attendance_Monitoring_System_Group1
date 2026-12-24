<?php

namespace App\Controllers;

class InstructorProfile extends PortalController
{
    public function index()
    {
        if ($this->authenticatedRole() !== 'instructor') {
            return redirect()->to('/');
        }

        $profile = $this->instructorProfile($this->authenticatedAccountId());
        if ($profile === []) {
            return redirect()->to('instructor/attendance')->with('error', 'Your instructor profile could not be found.');
        }

        $data = $this->dashboardViewData('instructor', 'profile', 'Instructor Profile');
        $data['instructorProfile'] = $profile;
        return view('pages/instructor/profile', $data);
    }
}
