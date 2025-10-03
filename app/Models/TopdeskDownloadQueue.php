<?php

namespace App\Models;

use CodeIgniter\Model;

class TopdeskDownloadQueue extends Model
{
    protected $table            = 'topdesk_download_queue';
    protected $primaryKey       = 'id';
    protected $allowedFields = ['action_id', 'claim_id', 'filename', 'download_url','status'];
    
}
