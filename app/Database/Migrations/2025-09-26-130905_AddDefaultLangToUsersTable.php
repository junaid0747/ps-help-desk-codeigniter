<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDefaultLangToUsersTable extends Migration
{
    public function up()
    {
       if (! $this->db->fieldExists('default_lang', 'users')) {
            $this->forge->addColumn('users', [
                'default_lang' => [
                    'type'       => 'TEXT',
                    'constraint' => 50,
                    'null'       => true,
                ],
            ]);
        }
    }

    public function down()
    {
       if ($this->db->fieldExists('default_lang', 'users')) {
            $this->forge->dropColumn('users', 'default_lang');
        }
    }
}
