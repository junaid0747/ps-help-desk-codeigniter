<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'salutation'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'first_name'     => ['type' => 'TEXT', 'null' => true],
            'added_by'       => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'admin'],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'username'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'email_verified' => ['type' => 'TINYINT', 'default' => 0],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'type'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'default' => 'user'],
            'customer_no'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'password'       => ['type' => 'VARCHAR', 'constraint' => 512],
            'enc_pass'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'added'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'updated'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'         => ['type' => 'INT', 'constraint' => 1, 'default' => 1],
            'profile_image'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'company_name'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'country'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);

        $this->forge->addKey('id', true); // Primary key
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
