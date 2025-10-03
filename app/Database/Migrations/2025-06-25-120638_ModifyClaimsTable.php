<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyClaimsTable extends Migration
{
    public function up()
    {
        $fields = [
            'images'                  => ['type' => 'VARCHAR', 'constraint' => 512, 'null' => true],
            'added'                   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ];

        $this->forge->modifyColumn('claims', $fields);
    }

    public function down()
    {
        //
    }
}
