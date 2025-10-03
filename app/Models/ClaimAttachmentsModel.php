<?php

namespace App\Models;

use CodeIgniter\Model;

class ClaimAttachmentsModel extends Model
{
    protected $table = 'claim_attachments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'attach_src',
        'added',
        'topdesk_attachment_id',
        'sas_url',
        'sas_expiry',
    ];
}
