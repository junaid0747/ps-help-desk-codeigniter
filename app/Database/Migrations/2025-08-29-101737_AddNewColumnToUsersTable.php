<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewColumnToUsersTable extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('country_short_code', 'users')) {
            $this->forge->addColumn('users', [
                'country_short_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('country_short_code', 'users')) {
            $this->forge->dropColumn('users', 'country_short_code');
        }
    }
}
