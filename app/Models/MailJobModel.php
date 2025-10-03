<?php

namespace App\Models;

use CodeIgniter\Model;

class MailJobModel extends Model
{
    protected $table      = 'mail_jobs';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'claim_id',
        'to_email',
        'subject',
        'status',
        'topdesk_status',
    ];

    protected $useTimestamps = true;
}
