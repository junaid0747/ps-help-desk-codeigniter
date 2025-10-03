<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeys extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'                 => ['type' => 'INT', 'constraint' => 11],
            'key'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'level'                => ['type' => 'INT', 'constraint' => 20, 'null' => true],
            'ignore_limits'           => ['type' => 'TINYINT', 'constraint' => 20, 'null' => true],
            'is_private_key'          => ['type' => 'TINYINT', 'constraint' => 20, 'null' => true],
            'ip_address'                 => ['type' => 'TEXT', 'null' => true],
            'date_created'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'key_activated'       => ['type' => 'TINYINT', 'constraint' => 225, 'default' => '1'],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('keys');
    }

    public function down()
    {
        $this->forge->dropTable('keys');
    }
}
