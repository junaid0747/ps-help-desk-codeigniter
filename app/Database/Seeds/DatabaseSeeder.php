<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Call all seeders here
        $this->call('AdminSeeder');
        // Add more seeders as needed...
    }
}
