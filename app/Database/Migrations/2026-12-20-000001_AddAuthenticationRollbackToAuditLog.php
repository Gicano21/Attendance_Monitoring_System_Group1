<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAuthenticationRollbackToAuditLog extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('audit_logs')) {
            return;
        }
        if (!$this->db->fieldExists('previous_password_hash', 'audit_logs')) {
            $this->forge->addColumn('audit_logs', [
                'previous_password_hash' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'details',
                ],
            ]);
        }
        if (!$this->db->fieldExists('restored_at', 'audit_logs')) {
            $this->forge->addColumn('audit_logs', [
                'restored_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'previous_password_hash',
                ],
            ]);
        }
    }

    public function down()
    {
        if (!$this->db->tableExists('audit_logs')) {
            return;
        }
        if ($this->db->fieldExists('restored_at', 'audit_logs')) {
            $this->forge->dropColumn('audit_logs', 'restored_at');
        }
        if ($this->db->fieldExists('previous_password_hash', 'audit_logs')) {
            $this->forge->dropColumn('audit_logs', 'previous_password_hash');
        }
    }
}
