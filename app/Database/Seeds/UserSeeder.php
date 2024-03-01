<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            'tu_id' => 1,
            'tu_password' => password_hash('admin123', PASSWORD_DEFAULT),
            'tu_nama' => 'Admin',
            'tu_employee_id' => '0000',
            'tu_email' => 'superadmin',
            'tu_department_id' => '0000',
            'tu_kode_cabang' => '001',
            // 'tu_created_at' => date('Y-m-d H:i:s'),
            // 'tu_updated_at' => date('Y-m-d H:i:s'),
            'tu_last_login' => null,
        ];

        // Insert the data into the database
        $this->db->table('t_users')->insert($users);
    }
}
