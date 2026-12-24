<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Throwable;

class AuditLogService
{
    public function __construct(private ?BaseConnection $db = null)
    {
        $this->db ??= db_connect();
    }

    public function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        array $details = [],
        ?int $actorId = null,
        ?string $actorRole = null,
        ?string $previousPasswordHash = null
    ): void {
        try {
            if (!$this->db->tableExists('audit_logs')) {
                return;
            }
            $authSessionField = config('Auth')->sessionConfig['field'];
            $session = session($authSessionField) ?? [];
            $row = [
                'actor_id' => $actorId ?? ($session['id'] ?? null),
                'actor_role' => $actorRole,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'details' => $details === [] ? null : json_encode($details, JSON_UNESCAPED_SLASHES),
                'created_at' => date('Y-m-d H:i:s'),
            ];
            if ($this->db->fieldExists('previous_password_hash', 'audit_logs')) {
                $row['previous_password_hash'] = $previousPasswordHash;
            }
            $this->db->table('audit_logs')->insert($row);
        } catch (Throwable $exception) {
            log_message('error', 'Could not write audit log: {message}', [
                'message' => $exception->getMessage(),
            ]);
        }
    }

    public function records(?string $action = null): array
    {
        if (!$this->db->tableExists('audit_logs')) {
            return [];
        }
        $builder = $this->db->table('audit_logs');
        if ($action !== null && in_array($action, ['restore', 'authentication_change', 'login_lockdown'], true)) {
            $builder->where('action', $action);
        }
        return $builder->orderBy('created_at', 'DESC')->limit(500)->get()->getResultArray();
    }
}
