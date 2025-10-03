<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTopdeskWebhookSyncTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true, 'null' => false],
            'incident_number' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'webhook_data'    => ['type' => 'TEXT', 'null' => true],
            'received_at'     => ['type' => 'DATETIME', 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'description'      => ['type' => 'TEXT', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('topdesk_webhook_sync');
    }

    public function down()
    {
        $this->forge->dropTable('topdesk_webhook_sync');
    }
}
