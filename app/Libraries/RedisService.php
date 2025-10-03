<?php

namespace App\Libraries;

use Predis\Client;

class RedisService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'scheme'   => 'tcp',
            'host'     => env('redis.host'),
            'port'     => env('redis.port'),
            'database' => env('redis.database'),
            'username' => env('redis.username'),
            'password' => env('redis.password'),
        ]);
    }

    public function getClient()
    {
        return $this->client;
    }
}
