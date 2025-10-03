<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClaimsChat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'claim_id'    => ['type' => 'INT', 'constraint' => 11],
            'sender_id'   => ['type' => 'VARCHAR', 'constraint' => 225],
            'admin_sent'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'message'     => ['type' => 'TEXT','null' => true],
            'added_date'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'added_time'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'is_read'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_alerted'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'incident_last_action_id'  => ['type' => 'VARCHAR', 'constraint' => 255,'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('claims_chat');
    }

    public function down()
    {
        $this->forge->dropTable('claims_chat');
    }
}
