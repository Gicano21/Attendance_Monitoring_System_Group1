<?php

namespace App\Controllers;

use App\Services\AuditLogService;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAudit extends PortalController
{
    public function index()
    {
        if ($this->authenticatedRole() !== 'admin') {
            return redirect()->to('/');
        }
        $action = (string) ($this->request->getGet('action') ?? '');
        $action = in_array($action, ['restore', 'authentication_change', 'login_lockdown'], true) ? $action : null;
        return view('pages/admin/audit-log', [
            'role' => 'admin',
            'page' => 'audit-log',
            'title' => 'Audit Log',
            'action' => $action,
            'records' => (new AuditLogService())->records($action),
        ]);
    }

    public function export(): ResponseInterface
    {
        if ($this->authenticatedRole() !== 'admin') {
            return redirect()->to('/');
        }
        $action = (string) ($this->request->getGet('action') ?? '');
        $action = in_array($action, ['restore', 'authentication_change', 'login_lockdown'], true) ? $action : null;
        $rows = (new AuditLogService())->records($action);

        $stream = fopen('php://temp', 'w');
        fputcsv($stream, ['Timestamp', 'Action', 'Entity type', 'Entity ID', 'Actor role', 'Actor ID', 'Details']);
        foreach ($rows as $row) {
            fputcsv($stream, [
                $row['created_at'],
                $row['action'],
                $row['entity_type'],
                $row['entity_id'],
                $row['actor_role'],
                $row['actor_id'],
                $row['details'],
            ]);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="audit-log.csv"')
            ->setBody($csv);
    }
}
