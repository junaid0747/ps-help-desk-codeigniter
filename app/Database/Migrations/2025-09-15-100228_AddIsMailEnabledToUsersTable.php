<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsMailEnabledToUsersTable extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('is_email_enabled', 'users')) {
            $this->forge->addColumn('users', [
                'is_email_enabled' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('is_email_enabled', 'users')) {
            $this->forge->dropColumn('users', 'is_email_enabled');
        }
    }
}
