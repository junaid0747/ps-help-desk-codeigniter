<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTopdeskAttachmentIdToClaimAttachments extends Migration
{
    public function up()
    {
         $this->forge->addColumn('claim_attachments', [
            'topdesk_attachment_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'attach_src', // Place after attach_src if supported by your DB
            ],
        ]);
    }

    public function down()
    {
         $this->forge->dropColumn('claim_attachments', 'topdesk_attachment_id');
    }
}
