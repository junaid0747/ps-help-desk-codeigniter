<?php

namespace Config;

use CodeIgniter\Settings\Config\Settings as BaseSettings;

class Settings extends BaseSettings
{
    public $table = 'settings'; 

    // Optionally, define other settings or configurations
    public $someSetting = 'default_value';
}
