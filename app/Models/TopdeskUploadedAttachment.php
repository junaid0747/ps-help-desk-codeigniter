<?php

namespace App\Models;

use CodeIgniter\Model;

class TopdeskUploadedAttachment extends Model
{
    protected $table            = 'topdesk_uploaded_attachments';
    protected $primaryKey       = 'id';
    protected $allowedFields = [
        'incident_id',
        'topdesk_attachment_id',
        'claim_id',
        'file_name',
        'status',
        'created_at',
        'updated_at',
    ];

}
