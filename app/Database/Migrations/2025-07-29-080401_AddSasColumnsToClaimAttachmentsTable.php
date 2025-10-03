<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSasColumnsToClaimAttachments extends Migration
{
    public function up()
    {
        $this->forge->addColumn('claim_attachments', [
            'sas_url' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'attach_src',
            ],
            'sas_expiry' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'after'      => 'sas_url',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('claim_attachments', ['sas_url', 'sas_expiry']);
    }
}
