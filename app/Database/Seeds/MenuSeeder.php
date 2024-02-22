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
            ],

            // nasabah
            [
                'm_name' => 'Nasabah',
                'm_url' => 'nasabah',
                'm_icon' => 'ti ti-user menu-icon',                                           
            ],
            [
                'm_name' => 'Slik',
                'm_url' => 'slik',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'Dokumen Lengkap',
                'm_url' => 'dokumen-lengkap',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            // nasabah
            
            [
                'm_name' => 'Approval Data',
                'm_url' => 'approval-data',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],

            // mak
            [
                'm_name' => 'Registrasi MAK',
                'm_url' => 'mak',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'SPPK SME',
                'm_url' => 'sme',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'SPPK KCU',
                'm_url' => 'kcu',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'PK',
                'm_url' => 'pk',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'PK Menunggu Cair',
                'm_url' => 'pk-done',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'PK Cair',
                'm_url' => 'pk-cair',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            //  mak

            // credit scoring
            [
                'm_name' => 'Request Inquiry Pefindo',
                'm_url' => 'rpefindo',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'Laporan Pefindo',
                'm_url' => 'laporan-pefindo',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            // credit scoring

            // laporan
            [
                'm_name' => 'Laporan Nasabah',
                'm_url' => 'laporan-nasabah',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'Laporan Dashboard',
                'm_url' => 'laporan-dashboard',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'Pipeline Lending',
                'm_url' => 'pipeline',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'Ranking Pencairan',
                'm_url' => 'pencairan',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            [
                'm_name' => 'Laporan Scoreboard',
                'm_url' => 'laporan-score',
                'm_icon' => 'ti ti-id menu-icon',                                           
            ],
            // laporan            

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
            // account officer
            [
                'm_name' => 'Account Officer',
                'm_url' => '#',
                'm_icon' => 'ti ti-settings menu-icon',                                           
            ],
            [
                'm_name' => 'Blacklist Data',
                'm_url' => 'blacklist',
                'm_icon' => 'ti ti-settings menu-icon',                                           
            ],
            // account officer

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
