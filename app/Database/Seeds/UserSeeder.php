<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'username'     => 'admin',
                'email'        => 'admin@rentalmobil.com',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Administrator',
                'no_telepon'   => '081234567890',
                'role'         => 'admin',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'username'     => 'operator',
                'email'        => 'operator@rentalmobil.com',
                'password'     => password_hash('operator123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Operator Rental',
                'no_telepon'   => '081234567891',
                'role'         => 'operator',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'username'     => 'sopir1',
                'email'        => 'sopir@rentalmobil.com',
                'password'     => password_hash('sopir123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Sopir Satu',
                'no_telepon'   => '081234567892',
                'role'         => 'sopir',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($users);
    }
}