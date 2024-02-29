<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuAbsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'm_name' => 'Dashboard',
                'm_url' => 'dashboard',
                'm_icon' => 'ti ti-device-desktop-analytics menu-icon',                                           
            ],           
            [
                'm_name' => 'Rekonsiliasi',
                'm_url' => '#rekonsiliasi',
                'm_icon' => 'ti ti-scale menu-icon',                                           
            ],
            [
                'm_name' => 'FDS',
                'm_url' => '#fds',
                'm_icon' => 'ti ti-shield-check menu-icon',                                           
            ],
            [
                'm_name' => 'Mobil',
                'm_url' => '#Mobil',
                'm_icon' => 'ti ti-calendar-time menu-icon',                                           
            ],
            [
                'm_name' => 'RuanganMeeting',
                'm_url' => '#raungan',
                'm_icon' => 'ti ti-calendar-time menu-icon',                                           
            ],
            [
                'm_name' => 'PenomoranSurat',
                'm_url' => '#surat',
                'm_icon' => 'ti ti-clipboard-list menu-icon',                                           
            ],
            [
                'm_name' => 'Menu',
                'm_url' => 'menu',
                'm_icon' => 'ti ti-adjustments-horizontal menu-icon',                                           
            ],
            [
                'm_name' => 'Permission',
                'm_url' => 'user/permission',
                'm_icon' => 'ti ti-license menu-icon',                                           
            ],
            [
                'm_name' => 'User',
                'm_url' => '#user',
                'm_icon' => 'ti ti-scale menu-icon',                                           
            ],
            [
                'm_name' => 'Mobils',
                'm_url' => 'mobil',
                'm_icon' => 'ti ti-car menu-icon',                                           
            ],
            [
                'm_name' => 'Ruangan Meeting',
                'm_url' => 'room',
                'm_icon' => 'ti ti-home menu-icon',                                           
            ],
            [
                'm_name' => 'Ubah Password',
                'm_url' => "'user/edit/' . session()->get('user_id')",
                'm_icon' => 'ti ti-lock-access menu-icon',                                           
            ],
            [
                'm_name' => 'Logout',
                'm_url' => 'logout',
                'm_icon' => 'ti ti-logout menu-icon',                                           
            ],
            [
                'm_name' => '-',
                'm_url' => '#',
                'm_icon' => '-',                                           
            ],
        ];
        
        $this->db->table('m_menu')->insertBatch($data);
    }
}
