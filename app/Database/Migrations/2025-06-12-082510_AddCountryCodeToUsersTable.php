<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCountryCodeToUsersTable extends Migration
{
    public function up()
    {
        $fields = [
            'country_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ];

        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'country_code');
    }
}
