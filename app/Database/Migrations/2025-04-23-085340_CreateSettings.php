<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'class'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'key' => ['type' => 'varchar','constraint' => 255,],
            'name'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'value'   => ['type' => 'TEXT','null' => true],
            'type' => ['type' => 'varchar','constraint' => 31,'default' => 'string',],
            'context' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'datetime','null' => false,],
            'updated_at' => ['type' => 'datetime','null' => false,],
            
           
        ]);

        $this->forge->addKey(['class', 'name', 'context'], true); // Composite primary key
        $this->forge->createTable('settings');
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
