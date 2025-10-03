<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admin = [
            'first_name' => 'Admin',
            'name'       => 'Admin',
            'username'   => 'admin',
            'email'      => 'app.admin@parts-specialists.com',
            'password'   => password_hash('Q9!pstZ7#bRp2@XmL4', PASSWORD_DEFAULT),
            'type'       => 'admin',
            'status'     => 1,
        ];

        $builder = $this->db->table('users');

        // If not exists, insert; else (optionally) update
        $exists = $builder->where('email', $admin['email'])->countAllResults();
        if (! $exists) {
            $builder->insert($admin);
        } else {
            // Optional: keep certain fields in sync
            $builder->where('email', $admin['email'])->update([
                'first_name' => 'Admin',
                'name'       => 'Admin',
                'status'     => 1,
                'type'       => 'admin',
            ]);
        }
    }
}
