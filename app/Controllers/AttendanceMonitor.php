<?php

namespace App\Controllers;

use App\Services\AttendanceMonitorService;
use App\Services\AttendanceTimeInService;
use CodeIgniter\HTTP\ResponseInterface;

class AttendanceMonitor extends BaseController
{
    public function run(): ResponseInterface
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        $expectedToken = trim((string) env('ATTENDANCE_CRON_TOKEN', ''));
        if ($expectedToken === '') {
            return $this->response->setStatusCode(503)->setJSON([
                'success' => false,
                'message' => 'The attendance monitor token is not configured.',
            ]);
        }

        $authorization = trim($this->request->getHeaderLine('Authorization'));
        $providedToken = preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches) === 1
            ? trim($matches[1])
            : '';
        if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'The attendance monitor token is invalid.',
            ]);
        }

        if (!AttendanceMonitorService::isCheckDue()) {
            return $this->response->setJSON([
                'success' => true,
                'status' => 'skipped',
                'time_ins_recorded' => 0,
            ]);
        }

        $recorded = (new AttendanceMonitorService(
            new AttendanceTimeInService(db_connect())
        ))->runIfDue();

        if ($recorded === null) {
            return $this->response->setJSON([
                'success' => true,
                'status' => 'skipped',
                'time_ins_recorded' => 0,
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'status' => 'checked',
            'time_ins_recorded' => $recorded,
        ]);
    }
}
