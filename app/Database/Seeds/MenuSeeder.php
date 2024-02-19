<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'm_name' => 'Dashboard',
                'm_url' => 'dashboard',
                'm_icon' => 'ti ti-device-desktop-analytics',                           
                'm_parent' => 0,
                'm_module_id' => 1
            ],
            [
                'm_name' => 'Rekonsiliasi',
                'm_url' => '#rekonsiliasi',
                'm_icon' => 'ti ti-scale',                           
                'm_parent' => 1,
                'm_module_id' => 1
            ],
            [
                'm_name' => 'FDS',
                'm_url' => '#fds',
                'm_icon' => 'ti ti-shield-check',                           
                'm_parent' => 1,
                'm_module_id' => 1
            ],
            [
                'm_name' => 'Menu',
                'm_url' => 'menu',
                'm_icon' => 'ti ti-adjustments-horizontal',                           
                'm_parent' => 0,
                'm_module_id' => 0
            ],
            [
                'm_name' => 'User',
                'm_url' => '#user',
                'm_icon' => 'ti ti-scale',                           
                'm_parent' => 1,
                'm_module_id' => 0
            ],
            [
                'm_name' => 'Ubah Password',
                'm_url' => "'user/edit/' . session()->get('user_id')",
                'm_icon' => 'ti ti-lock-access',                           
                'm_parent' => 0,
                'm_module_id' => 0
            ],
            [
                'm_name' => 'Logout',
                'm_url' => 'logout',
                'm_icon' => 'ti ti-logout',                           
                'm_parent' => 0,
                'm_module_id' => 0
            ],
        ];
        
        $this->db->table('m_menu')->insertBatch($data);
    }
}
