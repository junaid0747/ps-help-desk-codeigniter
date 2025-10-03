<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserOtps extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'user_id'    => ['type' => 'INT'],
            'otp'        => ['type' => 'VARCHAR', 'constraint' => 6],
            'expires_at' => ['type' => 'DATETIME'],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('user_otps');
    }

    public function down()
    {
        $this->forge->dropTable('user_otps');
    }
}
