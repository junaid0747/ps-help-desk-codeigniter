<?php

namespace App\Models;

use CodeIgniter\Model;

class UserTokenModel extends Model
{
    protected $table            = 'user_tokens';
    protected $primaryKey       = 'id';
    protected $allowedFields = ['user_id', 'device_id', 'device_token', 'device_type', 'app_version', 'app_name', 'max_validity', 'added_date','added_time', 'updated_date', 'updated_time','status']; // Add other fields as needed
}
