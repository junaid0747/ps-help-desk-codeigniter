<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUserTokensAddCompositeKeyAndMaxValidity extends Migration
{
    public function up()
    {
        $this->forge->addColumn('user_tokens', [
        'max_validity' => [
            'type'       => 'DATE',
            'null'       => true,
            'after'      => 'app_name' // optional: place it logically
        ],
    ]);

    }

    public function down()
    {
         $this->forge->dropColumn('claim_attachments', 'max_validity');
    }
}
