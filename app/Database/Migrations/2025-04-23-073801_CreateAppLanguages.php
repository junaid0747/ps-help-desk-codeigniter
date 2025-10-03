<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppLanguages extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
            ],
            'name_ar' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'short_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '5',
            ],
            'is_default' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'position' => [
                'type'       => 'ENUM',
                'constraint' => ['RLT', 'LTR'],
                'default'    => 'LTR',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['RLT', 'LTR'],
                'default'    => 'LTR',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('app_languages');
    }

    public function down()
    {
        $this->forge->dropTable('app_languages');
    }
}
