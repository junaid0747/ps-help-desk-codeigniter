<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMailJobsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'null' => false],
            'claim_id'       => ['type' => 'INT', 'null' => false],
            'to_email'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'subject'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'pending'],
            'topdesk_status' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
        ]);

        $this->forge->addKey('id', true); // primary key
        $this->forge->createTable('mail_jobs');
    }

    public function down()
    {
        $this->forge->dropTable('mail_jobs');
    }
}
