<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubmenuAbsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'ms_name' => 'Import Rekonsiliasi',
                'ms_url' => 'rekonsiliasi/import',
                'ms_menu_id' => 2,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Laporan Rekonsiliasi',
                'ms_url' => 'rekonsiliasi',
                'ms_menu_id' => 2,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Import Dokumen',
                'ms_url' => 'fds/import',
                'ms_menu_id' => 3,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Laporan Fraud',
                'ms_url' => 'fds',
                'ms_menu_id' => 3,                       
                'ms_order' => 2,
            ],            
            [
                'ms_name' => 'Import Aktivitas Nasabah',
                'ms_url' => 'aktivitas-nasabah/import',
                'ms_menu_id' => 3,                       
                'ms_order' => 3,
            ],     
            [
                'ms_name' => 'Laporan Aktivitas Nasabah',
                'ms_url' => 'aktivitas-nasabah/result',
                'ms_menu_id' => 3,                       
                'ms_order' => 4,
            ],     
            [
                'ms_name' => 'Request Mobil',
                'ms_url' => 'booking-mobil/find-form',
                'ms_menu_id' => 4,                       
                'ms_order' => 1,
            ],  
            [
                'ms_name' => 'List Peminjaman',
                'ms_url' => 'booking-mobil/list',
                'ms_menu_id' => 4,                       
                'ms_order' => 2,
            ],  
            [
                'ms_name' => 'Setujui Peminjaman',
                'ms_url' => 'approval-mobil',
                'ms_menu_id' => 4,                       
                'ms_order' => 3,
            ],  
            [
                'ms_name' => 'Pengambilan Kunci',
                'ms_url' => 'ambil-mobil',
                'ms_menu_id' => 4,                       
                'ms_order' => 4,
            ],  
            [
                'ms_name' => 'Pengembalian Peminjaman',
                'ms_url' => 'pengembalian-mobil',
                'ms_menu_id' => 4,                       
                'ms_order' => 5,
            ],  
            [
                'ms_name' => 'Laporan Peminjaman',
                'ms_url' => 'mobil/history',
                'ms_menu_id' => 4,                       
                'ms_order' => 6,
            ],  
            [
                'ms_name' => 'List Ruangan',
                'ms_url' => 'room/meeting',
                'ms_menu_id' => 5,                       
                'ms_order' => 1,
            ],            
            [
                'ms_name' => 'List Peminjaman',
                'ms_url' => 'room/list',
                'ms_menu_id' => 5,                       
                'ms_order' => 2,
            ],            
            [
                'ms_name' => 'Setujui Peminjaman',
                'ms_url' => 'room/approval',
                'ms_menu_id' => 5,                       
                'ms_order' => 3,
            ],            
            [
                'ms_name' => 'Konfirmasi Selesai',
                'ms_url' => 'room/konfirmasi-selesai',
                'ms_menu_id' => 5,                       
                'ms_order' => 4,
            ],            
            [
                'ms_name' => 'Laporan Peminjaman',
                'ms_url' => 'room/laporan-peminjaman',
                'ms_menu_id' => 5,                       
                'ms_order' => 5,
            ],         
            [
                'ms_name' => 'List Dokumen',
                'ms_url' => 'document/all',
                'ms_menu_id' => 6,                       
            ],            
            [
                'ms_name' => 'List Peminjaman',
                'ms_url' => 'document/list',
                'ms_menu_id' => 6,                       
            ],            
            [
                'ms_name' => 'Approval Peminjaman',
                'ms_url' => 'document/approval',
                'ms_menu_id' => 6,                       
            ],                                  
            [
                'ms_name' => 'Laporan Peminjaman',
                'ms_url' => 'document/laporan-peminjaman',
                'ms_menu_id' => 6,                       
            ],         
            [
                'ms_name' => 'Managemen Dokumen',
                'ms_url' => 'document/management-dokumen',
                'ms_menu_id' => 6,                       
            ],            
            [
                'ms_name' => 'Request Nomor Surat',
                'ms_url' => 'surat/request',
                'ms_menu_id' => 7,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'List Request Internal',
                'ms_url' => 'surat/internal',
                'ms_menu_id' => 7,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'List Request Eksternal',
                'ms_url' => 'surat/eksternal',
                'ms_menu_id' => 7,                       
                'ms_order' => 3,
            ],
            [
                'ms_name' => 'Laporan Surat Internal',
                'ms_url' => 'surat/laporanInternal',
                'ms_menu_id' => 7,                       
                'ms_order' => 4,
            ],
            [
                'ms_name' => 'Laporan Surat Eksternal',
                'ms_url' => 'surat/laporanEksternal',
                'ms_menu_id' => 7,                       
                'ms_order' => 5,
            ],
            //    
            [
                'ms_name' => 'List User',
                'ms_url' => 'user',
                'ms_menu_id' => 10,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Register User',
                'ms_url' => 'user/register',
                'ms_menu_id' => 10,
                'ms_order' => 2,           
            ],

        ];
        
        $this->db->table('m_sub_menu')->insertBatch($data);
    }
}
