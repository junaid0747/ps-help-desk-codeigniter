<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Storage extends BaseConfig
{
    public string $type;

    public function __construct()
    {
        parent::__construct();

        $this->type = env('STORAGE_TYPE') ?: 'local';
    }
}
