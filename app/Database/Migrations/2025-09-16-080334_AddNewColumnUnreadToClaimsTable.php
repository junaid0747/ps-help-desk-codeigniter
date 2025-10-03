<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewColumnUnreadToClaimsTable extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('unread', 'claims')) {
            $this->forge->addColumn('claims', [
                'unread' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'null'       => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('unread', 'claims')) {
            $this->forge->dropColumn('claims', 'unread');
        }
    }
}
