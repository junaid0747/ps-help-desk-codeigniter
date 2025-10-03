<?php

namespace App\Models;

use CodeIgniter\Model;

class UserOtpModel extends Model
{
    protected $table            = 'user_otps';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['user_id','otp','expires_at',];
}
