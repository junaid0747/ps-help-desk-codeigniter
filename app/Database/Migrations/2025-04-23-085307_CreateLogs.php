<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLogs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'uri'                 => ['type' => 'VARCHAR', 'constraint' => 255],
            'method'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'params'                => ['type' => 'TEXT', 'null' => true],
            'api_key'           => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'ip_address'          => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'time'                 => ['type' => 'INT','constraint' => 11, 'null' => true],
            'rtime'          => ['type' => 'FLOAT', 'null' => true],
            'authorized'       => ['type' => 'VARCHAR', 'constraint' => 1],
            'response_code'       => ['type' => 'SMALLINT', 'constraint' => 3],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('logs');
    }

    public function down()
    {
        $this->forge->dropTable('logs');
    }
}
