<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTopdeskDownloadQueue extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'action_id'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'claim_id'       => ['type' => 'INT', 'unsigned' => true],
            'filename'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'download_url'   => ['type' => 'TEXT'],
            'status'         => ['type' => 'ENUM', 'constraint' => ['pending', 'processing', 'done', 'failed'], 'default' => 'pending'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('topdesk_download_queue');
    }

    public function down()
    {
        $this->forge->dropTable('topdesk_download_queue');
    }
}
