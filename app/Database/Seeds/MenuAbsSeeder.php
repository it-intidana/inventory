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
                'm_icon' => 'ti ti-device-desktop-analytics',                                           
                'm_module_id' => 'MD1'
            ],           
            [
                'm_name' => 'Rekonsiliasi',
                'm_url' => '#rekonsiliasi',
                'm_icon' => 'ti ti-scale',                                           
                'm_module_id' => 'MD1'
            ],
            [
                'm_name' => 'FDS',
                'm_url' => '#fds',
                'm_icon' => 'ti ti-shield-check',                                           
                'm_module_id' => 'MD1'
            ],
            [
                'm_name' => 'Mobil',
                'm_url' => '#Mobil',
                'm_icon' => 'ti ti-calendar-time',                                           
                'm_module_id' => 'MD3'
            ],
            [
                'm_name' => 'RuanganMeeting',
                'm_url' => '#raungan',
                'm_icon' => 'ti ti-calendar-time',                                           
                'm_module_id' => 'MD3'
            ],
            [
                'm_name' => 'Document',
                'm_url' => '#document',
                'm_icon' => 'ti ti-files',                                           
                'm_module_id' => 'MD3'
            ],
            [
                'm_name' => 'PenomoranSurat',
                'm_url' => '#surat',
                'm_icon' => 'ti ti-clipboard-list',                                           
                'm_module_id' => 'MD4'
            ],
            [
                'm_name' => 'Menu',
                'm_url' => 'menu',
                'm_icon' => 'ti ti-adjustments-horizontal',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Permission',
                'm_url' => 'user/permission',
                'm_icon' => 'ti ti-license',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'User',
                'm_url' => '#user',
                'm_icon' => 'ti ti-scale',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Mobil',
                'm_url' => 'mobil',
                'm_icon' => 'ti ti-car',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Ruangan Meeting',
                'm_url' => 'room',
                'm_icon' => 'ti ti-home',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Document',
                'm_url' => 'document',
                'm_icon' => 'ti ti-file',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Ubah Password',
                'm_url' => "'user/edit/' . session()->get('user_id')",
                'm_icon' => 'ti ti-lock-access',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Logout',
                'm_url' => 'logout',
                'm_icon' => 'ti ti-logout',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => '',
                'm_url' => '#',
                'm_icon' => '-',                                           
                'm_module_id' => 'MD2'
            ],
        ];
        
        $this->db->table('m_menu')->insertBatch($data);
    }
}
