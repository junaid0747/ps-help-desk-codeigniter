<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
    /**
     * The directory that holds the Migrations and Seeds directories.
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Lets you choose which connection group to use if no other is specified.
     */
    public string $defaultGroup = 'default';

    /**
     * The default database connection.
     *
     * @var array<string, mixed>
     */
    // public array $default = [
    //     'DSN'      => '',
    //     'hostname' => 'localhost',
    //     'username' => 'root',
    //     'password' => '',
    //     'database' => 'parts_specialists',
    //     'DBDriver' => 'MySQLi',
    //     'DBPrefix'     => '',
    //     'pConnect'     => true,
    //     'DBDebug'      => true,
    //     'charset'      => 'utf8mb4',
    //     'DBCollat'     => 'utf8mb4_general_ci',
    //     'swapPre'      => '',
    //     'encrypt'      => false,
    //     'compress'     => false,
    //     'strictOn'     => false,
    //     'failover'     => [],
    //     'port'         => 3306,
    //     'numberNative' => false,
    //     'foundRows'    => false,
    //     'dateFormat'   => [
    //         'date'     => 'Y-m-d',
    //         'datetime' => 'Y-m-d H:i:s',
    //         'time'     => 'H:i:s',
    //     ],
    // ];


    public $default = [
        'DSN'      => '',
        'hostname' => '', // Will be set in constructor
        'username' => '', // Will be set in constructor
        'password' => '', // Will be set in constructor
        'database' => '', // Will be set in constructor
        'DBDriver' => 'MySQLi',
        'DBPrefix' => '',
        'pConnect' => false,
        'DBDebug'  => (ENVIRONMENT !== 'production'),
        'charset'  => 'utf8mb4',
        'DBCollat' => 'utf8mb4_general_ci',
        'port'     => 3306,
        'encrypt'  => [
            'ssl' => [
                'key'    => null,
                'cert'   => null,
                'ca_cert' => '', // Will be set in constructor
                'ca_path' => null,
                'cipher' => null,
                'verify' => true
            ]
        ],
        'options'  => [
            MYSQLI_CLIENT_SSL => true
        ]
    ];



    /**
     * This database connection is used when running PHPUnit database tests.
     *
     * @var array<string, mixed>
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',  // Needed to ensure we're working correctly with prefixes live. DO NOT REMOVE FOR CI DEVS
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => false,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

  public function __construct()
{
    parent::__construct();

    if (ENVIRONMENT === 'testing') {
        $this->defaultGroup = 'tests';
        return;
    }

    // Validate required configuration (password can be empty)
    $required = ['hostname', 'username', 'database'];
    foreach ($required as $key) {
        if (empty(env("database.default.{$key}"))) {
            throw new \RuntimeException("Database {$key} not configured");
        }
    }

    // Common settings
    $this->default = [
        'DSN'      => '',
        'hostname' => env('database.default.hostname'),
        'username' => env('database.default.username'),
        'password' => env('database.default.password') ?? '', // Handle null password
        'database' => env('database.default.database'),
        'DBDriver' => 'MySQLi',
        'DBPrefix' => '',
        'pConnect' => false,
        'DBDebug'  => (ENVIRONMENT !== 'production'),
        'charset'  => 'utf8mb4',
        'DBCollat' => 'utf8mb4_general_ci',
        'port'     => (int) env('database.default.port', 3306),
    ];

    // Azure-specific SSL configuration
    if (str_contains($this->default['hostname'], 'mysql.database.azure.com')) {
        $certPath = ROOTPATH . env('DB_SSL_CA_PATH');
        if (!is_file($certPath)) {
            throw new \RuntimeException("Azure SSL certificate not found at: $certPath");
        }

        $this->default['encrypt'] = [
            'ssl' => [
                'key'    => null,
                'cert'   => null,
                'ca_cert' => $certPath,
                'ca_path' => null,
                'cipher' => null,
                'verify' => true
            ]
        ];
        $this->default['options'] = [
            MYSQLI_CLIENT_SSL => true
        ];
    } else {
        // Local development configuration
        $this->default['encrypt'] = false;
        $this->default['options'] = [];
    }
}
}
