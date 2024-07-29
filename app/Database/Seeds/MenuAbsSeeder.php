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
            // [
            //     'm_name' => 'Permintaan Barang',
            //     'm_url' => 'minta',
            //     'm_icon' => 'ti ti-truck',  
            //     'm_module_id' => 'MD3'                                         
            // ],
            [
                'm_name' => 'Peminjaman Barang',
                'm_url' => 'pinjam',
                'm_icon' => 'ti ti-package',                                           
                'm_module_id' => 'MD4'
            ],
            // [
            //     'm_name' => 'Mutasi Barang',
            //     'm_url' => 'mutasi',
            //     'm_icon' => 'ti ti-package',                                           
            //     'm_module_id' => 'MD4'
            // ],
            // [
            //     'm_name' => 'Pemusnahan Barang',
            //     'm_url' => 'musnah',
            //     'm_icon' => 'ti ti-package',                                           
            //     'm_module_id' => 'MD4'
            // ],
            // [
            //     'm_name' => 'Kehilangan Barang',
            //     'm_url' => 'hilang',
            //     'm_icon' => 'ti ti-package',                                           
            //     'm_module_id' => 'MD5'
            // ],
            [
                'm_name' => 'Managemen Barang',
                'm_url' => 'barang',
                'm_icon' => 'ti ti-package',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Nomor Inventaris',
                'm_url' => 'barang/inventaris',
                'm_icon' => 'ti ti-book',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Barang Masuk',
                'm_url' => 'barangmasuk',
                'm_icon' => 'ti ti-package',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Barang Keluar',
                'm_url' => 'barangkeluar',
                'm_icon' => 'ti ti-package',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Laporan Barang',
                'm_url' => 'laporan',
                'm_icon' => 'ti ti-folder',
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Menu',
                'm_url' => 'menu',
                'm_icon' => 'ti ti-adjustments-horizontal',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'Akses',
                'm_url' => 'user/permission',
                'm_icon' => 'ti ti-license',                                           
                'm_module_id' => 'MD2'
            ],
            [
                'm_name' => 'User',
                'm_url' => 'user',
                'm_icon' => 'ti ti-scale',                                           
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
        ];
        
        $this->db->table('m_menu')->insertBatch($data);
    }
}
