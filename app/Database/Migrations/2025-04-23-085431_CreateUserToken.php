<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserToken extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'constraint' => 11],
            'device_id'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'device_token'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'device_type'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'ios'],
            'app_version'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'app_name'       => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Parts Specialists', 'null' => true],
            'added_date'     => ['type' => 'DATE'],
            'added_time'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'updated_date'   => ['type' => 'DATE', 'null' => true],
            'updated_time'   => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'status'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);

        $this->forge->addKey('id', true); // Primary key
        $this->forge->createTable('user_tokens');
    }

    public function down()
    {
        $this->forge->dropTable('user_tokens');
    }
}
