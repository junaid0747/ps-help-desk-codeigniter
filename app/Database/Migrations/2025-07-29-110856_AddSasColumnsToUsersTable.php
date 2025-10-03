<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSasColumnsToUsersTable extends Migration
{
    public function up()
    {
        $fields = [];

        if (! $this->db->fieldExists('sas_url', 'users')) {
            $fields['sas_url'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'profile_image',
            ];
        }

        if (! $this->db->fieldExists('sas_blob_name', 'users')) {
            $fields['sas_blob_name'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'sas_url',
            ];
        }

        if (! $this->db->fieldExists('sas_expiry', 'users')) {
            $fields['sas_expiry'] = [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'sas_blob_name',
            ];
        }

        if (! empty($fields)) {
            $this->forge->addColumn('users', $fields);
        }
    }

    public function down()
    {
        $colsToDrop = [];

        if ($this->db->fieldExists('sas_url', 'users')) {
            $colsToDrop[] = 'sas_url';
        }
        if ($this->db->fieldExists('sas_blob_name', 'users')) {
            $colsToDrop[] = 'sas_blob_name';
        }
        if ($this->db->fieldExists('sas_expiry', 'users')) {
            $colsToDrop[] = 'sas_expiry';
        }

        if (! empty($colsToDrop)) {
            $this->forge->dropColumn('users', $colsToDrop);
        }
    }
}
