<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\AttendanceTimeInService;
use CodeIgniter\HTTP\ResponseInterface;

class ESP32Endpoint extends BaseController
{
    public function preflight(): ResponseInterface
    {
        return $this->response->setStatusCode(204);
    }

    public function qrCode(): ResponseInterface
    {
        $payload = null;
        $rawBody = (string) file_get_contents('php://input');
        if ($rawBody !== '') {
            $decodedBody = json_decode($rawBody, true);
            $payload = is_array($decodedBody) ? $decodedBody : null;
        }
        if (!is_array($payload)) {
            try {
                $payload = $this->request->getJSON(true);
            } catch (\Throwable) {
                $payload = null;
            }
        }
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        if (!is_array($payload) || $payload === []) {
            $payload = [
                'id' => $this->request->getVar('id'),
                'role' => $this->request->getVar('role'),
            ];
        }

        $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);
        $role = strtolower(trim((string) ($payload['role'] ?? '')));
        if ($id === false || $id < 1 || !in_array($role, ['student', 'instructor'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'A valid id and role (student or instructor) are required.',
            ])->setStatusCode(422);
        }

        $db = db_connect();
        $table = $role === 'student' ? 'students' : 'instructors';
        $primaryKey = $role === 'student' ? 'student_id' : 'instructor_id';
        $participant = $db->table($table)
            ->select($primaryKey . ', in_campus')
            ->where($primaryKey, $id)
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        if ($participant === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'The ' . $role . ' was not found.',
            ])->setStatusCode(404);
        }

        $inCampus = !(bool) $participant['in_campus'];

        $db->transStart();
        $db->table($table)
            ->where($primaryKey, $id)
            ->update(['in_campus' => $inCampus]);

        $db->transComplete();
        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'The campus status could not be updated.',
            ])->setStatusCode(500);
        }

        $timeIns = $inCampus
            ? (new AttendanceTimeInService($db))->recordActiveForParticipant($role, $id)
            : 0;

        return $this->response->setJSON([
            'success' => true,
            'id' => $id,
            'role' => $role,
            'in_campus' => $inCampus,
            'attendance_recorded' => $timeIns > 0,
            'time_ins_recorded' => $timeIns,
            'message' => !$inCampus
                ? 'Campus exit recorded. Attendance time-outs are not recorded.'
                : ($timeIns === 0
                    ? 'Campus entry recorded. Time-in will be recorded when an assigned attendance schedule is active.'
                    : 'Campus entry recorded and attendance time-in saved.'),
        ]);
    }
}
