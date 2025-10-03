<?php

namespace App\Models;

use CodeIgniter\Model;

class TopdeskWebhookSync extends Model
{
    protected $table      = 'topdesk_webhook_sync';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'incident_number',
        'webhook_data',
        'received_at',
        'status',
        'created_at',
        'description',

    ];

    // protected $useTimestamps = false; 
}
