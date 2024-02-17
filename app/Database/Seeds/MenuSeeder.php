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
                'm_icon' => 'ti ti-device-desktop-analytics menu-icon',
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Rekonsiliasi',
                'm_url' => '#rekonsiliasi',
                'm_icon' => 'ti ti-scale menu-icon',
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'FDS',
                'm_url' => '#fds',
                'm_icon' => 'ti ti-shield-check menu-icon',
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'User',
                'm_url' => '#user',
                'm_icon' => 'ti ti-scale menu-icon',
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Rekonsiliasi',
                'm_url' => '#rekonsiliasi',
                'm_icon' => 'ti ti-lock-access menu-icon',
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Logout',
                'm_url' => '#logout',
                'm_icon' => 'ti ti-logout menu-icon',
                'm_class' => 'nav-item',                
            ],
        ];
        
        $this->db->table('m_menu')->insertBatch($data);
    }
}
