<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreateAdminSeeder extends Seeder
{
    public function run()
    {
        $password = password_hash('Sayang@123', PASSWORD_DEFAULT);
        $this->db->table('users')->insert([
            'username' => 'natama',
            'password_hash' => $password,
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
