<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'salutation', 'first_name', 'added_by', 'name', 'username', 'email', 'country_code','country_short_code','phone',
        'type', 'customer_no', 'password', 'enc_pass', 'added', 'updated', 'status',
        'profile_image', 'company_name', 'country','sas_expiry', 'sas_url','sas_blob_name','is_email_enabled','default_lang'
    ];

  
}
