<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAuditLog extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('audit_logs')) {
            $this->forge->addField([
                'audit_id' => [
                    'type' => 'INT',
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'actor_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'actor_role' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'action' => ['type' => 'VARCHAR', 'constraint' => 50],
                'entity_type' => ['type' => 'VARCHAR', 'constraint' => 50],
                'entity_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'details' => ['type' => 'TEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('audit_id', true);
            $this->forge->addKey(['action', 'created_at']);
            $this->forge->createTable('audit_logs', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('audit_logs')) {
            $this->forge->dropTable('audit_logs', true);
        }
    }
}
