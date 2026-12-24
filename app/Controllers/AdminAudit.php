<?php

namespace App\Controllers;

use App\Services\AuditLogService;
use App\Services\PortalIdentityService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserModel;
use RuntimeException;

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

    public function restoreAuthentication(int $auditId)
    {
        if ($this->authenticatedRole() !== 'admin') {
            return redirect()->to('/');
        }

        $db = db_connect();
        $audit = $db->table('audit_logs')
            ->where('audit_id', $auditId)
            ->where('action', 'authentication_change')
            ->get()->getRowArray();
        if ($audit === null) {
            return redirect()->to('myadmin/audit-log?action=authentication_change')
                ->with('error', 'Authentication change record not found.');
        }
        if (!empty($audit['restored_at'])) {
            return redirect()->to('myadmin/audit-log?action=authentication_change')
                ->with('error', 'This password has already been restored.');
        }

        $hash = (string) ($audit['previous_password_hash'] ?? '');
        $role = (string) ($audit['entity_type'] ?? '');
        $accountId = (int) ($audit['entity_id'] ?? 0);
        if ($hash === '' || !in_array($role, ['admin', 'instructor', 'student'], true) || $accountId < 1) {
            return redirect()->to('myadmin/audit-log?action=authentication_change')
                ->with('error', 'No rollback password is available for this authentication change.');
        }

        [$table, $key] = match ($role) {
            'admin' => ['admin_accounts', 'admin_id'],
            'instructor' => ['instructors', 'instructor_id'],
            'student' => ['students', 'student_id'],
        };

        $db->transStart();
        $db->table($table)->where($key, $accountId)->update(['password' => $hash]);
        try {
            $user = (new PortalIdentityService())->findAccount($role, $accountId);
            if ($user === null) {
                throw new RuntimeException('The portal Shield account was not found.');
            }
            $user->setPasswordHash($hash);
            model(UserModel::class)->save($user);
            $db->table('audit_logs')->where('audit_id', $auditId)->update([
                'restored_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Could not restore authentication password: {message}', [
                'message' => $exception->getMessage(),
            ]);
            return redirect()->to('myadmin/audit-log?action=authentication_change')
                ->with('error', 'The password could not be restored.');
        }
        $db->transComplete();
        if ($db->transStatus() === false) {
            return redirect()->to('myadmin/audit-log?action=authentication_change')
                ->with('error', 'The password could not be restored.');
        }

        return redirect()->to('myadmin/audit-log?action=authentication_change')
            ->with('success', 'Previous password restored successfully.');
    }
}
