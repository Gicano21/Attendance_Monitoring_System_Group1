<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class Home extends BaseController
{
    public function index()
    {
        try {
            $user = auth()->user();
        } catch (DatabaseException $exception) {
            log_message('error', 'Could not check the signed-in account: {message}', [
                'message' => $exception->getMessage(),
            ]);
            session()->setFlashdata('error', 'Unexpected database error. Please return here and try again.');
            return view('pages/home');
        }
        if ($user !== null) {
            $role = null;
            foreach (['admin', 'instructor', 'student'] as $candidate) {
                if ($user->inGroup($candidate)) {
                    $role = $candidate;
                    break;
                }
            }

            $destination = match ($role) {
                'admin' => 'myadmin/attendance',
                'instructor' => 'instructor/attendance',
                'student' => 'student/attendance',
                default => null,
            };
            if ($destination !== null) {
                return redirect()->to($destination)
                    ->with('error', 'You are already signed in. Log out first to open a login option.');
            }
        }

        return view('pages/home');
    }
}
