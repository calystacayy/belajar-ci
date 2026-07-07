<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun khusus agar mudah login
        $data = [
            [
                'username'   => 'admin123',
                'email'      => 'admin@toko.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date("Y-m-d H:i:s"),
            ],
            [
                'username'   => 'customer',
                'email'      => 'customer@toko.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date("Y-m-d H:i:s"),
            ]
        ];

        // Insert akun tetap
        $this->db->table('user')->insertBatch($data);

        // 2. Tambahan beberapa akun acak dengan Faker (Opsional)
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i < 5; $i++) {
            $dataFaker = [
                'username'   => $faker->userName,
                'email'      => $faker->email,
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => $faker->randomElement(['admin', 'guest']),
                'created_at' => date("Y-m-d H:i:s"),
            ];
            $this->db->table('user')->insert($dataFaker);
        }
    }
}