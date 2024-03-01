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
                'ms_menu_id' => 19,                       
            ],
            [
                'ms_name' => 'Laporan Rekonsiliasi',
                'ms_url' => 'rekonsiliasi',
                'ms_menu_id' => 19,                       
            ],
            [
                'ms_name' => 'Import Dokumen',
                'ms_url' => 'fds/import',
                'ms_menu_id' => 20,                       
            ],
            [
                'ms_name' => 'Laporan Fraud',
                'ms_url' => 'fds',
                'ms_menu_id' => 20,                       
            ],            
            [
                'ms_name' => 'List User',
                'ms_url' => 'user',
                'ms_menu_id' => 23,                       
            ],
            [
                'ms_name' => 'Register User',
                'ms_url' => 'user/register',
                'ms_menu_id' => 23,                       
            ],
            [
                'ms_name' => 'List Account Officer',
                'ms_url' => 'ao-cabang',
                'ms_menu_id' => 24,                       
            ],
            [
                'ms_name' => 'Tambah Account Officer',
                'ms_url' => 'ao-cabang/create',
                'ms_menu_id' => 24,                       
            ],
            [
                'ms_name' => 'Tidak ada Submenu',
                'ms_url' => '#',
                'ms_menu_id' => 28,                       
            ],
        ];
        
        $this->db->table('m_sub_menu')->insertBatch($data);
    }
}
