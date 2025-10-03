<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterWebhookDataColumn extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('topdesk_webhook_sync', [
            'webhook_data' => [
                'name' => 'webhook_data',
                'type' => 'LONGTEXT', // Use TEXT, MEDIUMTEXT, or LONGTEXT depending on size
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        //
    }
}
