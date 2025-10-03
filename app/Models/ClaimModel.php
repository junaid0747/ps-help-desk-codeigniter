<?php

namespace App\Models;

use CodeIgniter\Model;

class ClaimModel extends Model
{
    protected $table            = 'claims';
    protected $primaryKey       = 'id';
    protected $allowedFields = [
        'user_id',
        'item_no',
        'quantity',
        'reason',
        'details',
        'company',
        'chassis_number',
        'application_model',
        'images',
        'added',
        'updated',
        'close_date',
        'status',
        'incident_number',
        'topic',
        'subject',
        'question',
        'online_marketplace',
        'warranty_case_description',
        'lot_no',
        'request_call',
        'unread',
    ];
}
