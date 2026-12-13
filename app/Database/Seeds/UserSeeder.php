<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        foreach ([
            ['Admin Toko', 'admin', 'admin123', 'admin'],
            ['Sari (Staf)', 'staf', 'staf123sari', 'staf'],
            ['Budi (Staf)', 'staf2', 'staf123budi', 'staf'],
        ] as [$nama, $username, $password, $role]) {
            (new UserModel())->insert([
                'nama'          => $nama,
                'username'      => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role'          => $role,
                'aktif'         => 1,
            ]);
        }
    }
}
