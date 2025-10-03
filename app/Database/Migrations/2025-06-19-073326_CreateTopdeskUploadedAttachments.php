<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTopdeskUploadedAttachments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'incident_id'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'topdesk_attachment_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'claim_id'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'file_name'             => ['type' => 'TEXT', 'null' => true],
            'status'                => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true], // Fixed
            'created_at'            => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true, 'default' => null],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('topdesk_uploaded_attachments');
    }

    public function down()
    {
        $this->forge->dropTable('topdesk_uploaded_attachments');
    }
}
