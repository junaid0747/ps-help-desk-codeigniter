<?php

namespace App\Models;

use CodeIgniter\Model;

class ClaimsChatModel extends Model
{
    protected $table = 'claims_chat';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'claim_id',
        'sender_id',
        'admin_sent',
        'message',
        'added_date',
        'added_time',
        'is_read',
        'is_alerted',
        'status',
        'incident_last_action_id'
    ];
}
