<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClaimAttachments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11],
            'message_id'    => ['type' => 'INT', 'constraint' => 11,'null' => true],
            'attach_src' => ['type' => 'TEXT'],
            'added'      => ['type' => 'VARCHAR', 'constraint' => 20],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('claim_attachments');
    }

    public function down()
    {
        $this->forge->dropTable('claim_attachments');
    }
}
