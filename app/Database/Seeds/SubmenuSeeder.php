<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubmenuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'ms_name' => 'Import Rekonsiliasi',
                'ms_url' => 'rekonsiliasi/import',
                'ms_menu_id' => 1,
                'ms_class' => 'nav-item',                
            ],
            [
                'ms_name' => 'Laporan Rekonsiliasi',
                'ms_url' => 'rekonsiliasi',
                'ms_menu_id' => 1,
                'ms_class' => 'nav-item',                
            ],
            [
                'ms_name' => 'Import Dokumen',
                'ms_url' => 'fds/import',
                'ms_menu_id' => 2,
                'ms_class' => 'nav-item',                
            ],
            [
                'ms_name' => 'Laporan Fraud',
                'ms_url' => 'fds',
                'ms_menu_id' => 2,
                'ms_class' => 'nav-item',                
            ],            
            [
                'ms_name' => 'List User',
                'ms_url' => 'user',
                'ms_menu_id' => 3,
                'ms_class' => 'nav-item',                
            ],
            [
                'ms_name' => 'Register User',
                'ms_url' => 'user/register',
                'ms_menu_id' => 3,
                'ms_class' => 'nav-item',                
            ],
            [
                'ms_name' => 'Permission User',
                'ms_url' => 'user/permission',
                'ms_menu_id' => 3,
                'ms_class' => 'nav-item',                
            ],
            [
                'ms_name' => 'Menu',
                'ms_url' => 'menu',
                'ms_menu_id' => 3,
                'ms_class' => 'nav-item',                
            ],
        ];
        
        $this->db->table('m_sub_menu')->insertBatch($data);
    }
}
