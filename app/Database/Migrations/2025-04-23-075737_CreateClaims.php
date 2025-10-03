<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClaims extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'                 => ['type' => 'INT', 'constraint' => 11],
            'item_no'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => '0'],
            'quantity'                => ['type' => 'INT', 'constraint' => 20, 'default' => 0],
            'reason'                  => ['type' => 'VARCHAR', 'constraint' => 512, 'null' => true],
            'details'                 => ['type' => 'TEXT', 'null' => true],
            'company'                 => ['type' => 'VARCHAR', 'constraint' => 125, 'null' => true],
            'chassis_number'          => ['type' => 'VARCHAR', 'constraint' => 225, 'null' => true],
            'application_model'       => ['type' => 'VARCHAR', 'constraint' => 225, 'null' => true],
            'images'                  => ['type' => 'VARCHAR', 'constraint' => 512,'null' => true],
            'added'                   => ['type' => 'VARCHAR', 'constraint' => 20,'null' => true],
            'updated'                 => ['type' => 'TIMESTAMP', 'null' => true,],
            'close_date'              => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'                  => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'pending'],
            'incident_id'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'incident_number'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'incident_creator_id'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'incident_creator_name'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'topic'                   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'subject'                 => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'question'                => ['type' => 'TEXT', 'null' => true],
            'online_marketplace'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'warranty_case_description' => ['type' => 'TEXT', 'null' => true],
            'lot_no'                  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'request_call'            => ['type' => 'INT', 'constraint' => 255, 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('claims');
    }

    public function down()
    {
        $this->forge->dropTable('claims');
    }
}
