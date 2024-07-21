<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubmenuAbsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'ms_name' => 'List Barang',
                'ms_url' => 'pinjam/listBarang',
                'ms_menu_id' => 3,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'List Request Peminjaman',
                'ms_url' => 'pinjam/list',
                'ms_menu_id' => 3,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Persetujuan Kadiv',
                'ms_url' => 'pinjam/setuju',
                'ms_menu_id' => 3,                       
                'ms_order' => 3,
            ],
            [
                'ms_name' => 'Persetujuan GA',
                'ms_url' => 'pinjam/setuju/ga',
                'ms_menu_id' => 3,                       
                'ms_order' => 4,
            ],                        
            [
                'ms_name' => 'Laporan Peminjaman Barang',
                'ms_url' => 'pinjam/laporan',
                'ms_menu_id' => 3,                       
                'ms_order' => 5,
            ],     
            [
                'ms_name' => 'Request Mutasi Barang',
                'ms_url' => 'mutasi/form',
                'ms_menu_id' => 4,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'List Request Mutasi',
                'ms_url' => 'mutasi/list',
                'ms_menu_id' => 4,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Persetujuan Kadiv',
                'ms_url' => 'mutasi/setuju',
                'ms_menu_id' => 4,                       
                'ms_order' => 3,
            ],
            [
                'ms_name' => 'Persetujuan Ketua Operasional',
                'ms_url' => 'mutasi/setuju-cabang',
                'ms_menu_id' => 4,                       
                'ms_order' => 4,
            ],            
            [
                'ms_name' => 'List Mutasi Barang',
                'ms_url' => 'mutasi/list-mutasi',
                'ms_menu_id' => 4,                       
                'ms_order' => 5,
            ],     
            [
                'ms_name' => 'Laporan Peminjaman Barang',
                'ms_url' => 'mutasi/laporan',
                'ms_menu_id' => 4,                       
                'ms_order' => 6,
            ],
            [
                'ms_name' => 'Request Pemusnahan Barang',
                'ms_url' => 'musnah/form',
                'ms_menu_id' => 5,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'List Request Pemusnahan',
                'ms_url' => 'musnah/list',
                'ms_menu_id' => 5,                       
                'ms_order' => 2,
            ],            
            [
                'ms_name' => 'List Barang Musnah',
                'ms_url' => 'musnah/list-musnah',
                'ms_menu_id' => 5,                       
                'ms_order' => 3,
            ],
            [
                'ms_name' => 'Persetujuan Direksi',
                'ms_url' => 'musnah/setuju',
                'ms_menu_id' => 5,                       
                'ms_order' => 4,
            ],                        
            [
                'ms_name' => 'Laporan Pemusnahan Barang',
                'ms_url' => 'musnah/laporan',
                'ms_menu_id' => 5,                       
                'ms_order' => 5,
            ],
            [
                'ms_name' => 'Request Kehilangan Barang',
                'ms_url' => 'hilang/form',
                'ms_menu_id' => 6,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'List Request Kehilangan',
                'ms_url' => 'hilang/list',
                'ms_menu_id' => 6,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Memo Barang Hilang',
                'ms_url' => 'hilang/memo',
                'ms_menu_id' => 6,                       
                'ms_order' => 3,
            ],
            [
                'ms_name' => 'Persetujuan Direksi',
                'ms_url' => 'hilang/setuju',
                'ms_menu_id' => 6,                       
                'ms_order' => 4,
            ],            
            [
                'ms_name' => 'Nilai Inventaris Barang',
                'ms_url' => 'hilang/nilai-inventaris',
                'ms_menu_id' => 6,                       
                'ms_order' => 5,
            ],     
            [
                'ms_name' => 'Laporan Kehilangan Barang',
                'ms_url' => 'hilang/laporan',
                'ms_menu_id' => 6,                       
                'ms_order' => 6,
            ],
            //   
            [
                'ms_name' => 'List Barang',
                'ms_url' => 'barang',
                'ms_menu_id' => 7,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Inventaris Barang',
                'ms_url' => 'barang/inventaris',
                'ms_menu_id' => 7,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Laporan Barang',
                'ms_url' => 'barang/laporan',
                'ms_menu_id' => 7,                       
                'ms_order' => 3,
            ],            
            [
                'ms_name' => 'List Barang Masuk',
                'ms_url' => 'barang/masuk',
                'ms_menu_id' => 8,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Persetujuan Barang Masuk',
                'ms_url' => 'barang/masuk/setuju',
                'ms_menu_id' => 8,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Penomoran Inventaris',
                'ms_url' => 'barang/masuk/inventaris',
                'ms_menu_id' => 8,                       
                'ms_order' => 3,
            ],
            [
                'ms_name' => 'Laporan Barang Masuk',
                'ms_url' => 'barang/masuk/laporan',
                'ms_menu_id' => 8,
                'ms_order' => 4,           
            ],
            [
                'ms_name' => 'Pengembalian Barang',
                'ms_url' => 'barang/masuk/pengembalian',
                'ms_menu_id' => 8,                       
                'ms_order' => 5,
            ],
            [
                'ms_name' => 'List Barang Keluar',
                'ms_url' => 'barang/keluar',
                'ms_menu_id' => 9,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Persetujuan Barang Keluar',
                'ms_url' => 'barang/keluar/setuju',
                'ms_menu_id' => 9,                       
                'ms_order' => 2,
            ],
            [
                'ms_name' => 'Laporan Barang Keluar',
                'ms_url' => 'barang/keluar/laporan',
                'ms_menu_id' => 9,
                'ms_order' => 3,           
            ], 
            [
                'ms_name' => 'List User',
                'ms_url' => 'user',
                'ms_menu_id' => 12,                       
                'ms_order' => 1,
            ],
            [
                'ms_name' => 'Register User',
                'ms_url' => 'user/register',
                'ms_menu_id' => 12,
                'ms_order' => 2,           
            ],

        ];
        
        $this->db->table('m_sub_menu')->insertBatch($data);
    }
}
