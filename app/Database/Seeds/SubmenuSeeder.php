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
                'm_name' => 'Laporan Rekonsiliasi',
                'm_url' => 'rekonsiliasi',
                'ms_menu_id' => 1,
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Import Dokumen',
                'm_url' => 'fds/import',
                'ms_menu_id' => 2,
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Laporan Fraud',
                'm_url' => 'fds',
                'ms_menu_id' => 2,
                'm_class' => 'nav-item',                
            ],            
            [
                'm_name' => 'List User',
                'm_url' => 'user',
                'ms_menu_id' => 3,
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Register User',
                'm_url' => 'user/register',
                'ms_menu_id' => 3,
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Permission User',
                'm_url' => 'user/permission',
                'ms_menu_id' => 3,
                'm_class' => 'nav-item',                
            ],
            [
                'm_name' => 'Menu',
                'm_url' => 'menu',
                'ms_menu_id' => 3,
                'm_class' => 'nav-item',                
            ],
        ];
        
        $this->db->table('m_sub_menu')->insertBatch($data);
    }
}
