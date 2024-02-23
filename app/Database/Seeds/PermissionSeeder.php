<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $tp_department_ids = ['0017_1', '0013', '0028', '0017', '0021', '0027', '0023', '0023_1', '0018', '0001', '0002', '0003', '0024', '0025', '0026'];
        $nasabah = ['0017_1', '0013', '0028'];
        $silk = ['0017_1', '0017'];
        $dokumen = ['0021', '0027', '0028'];
        $mak = ['0023', '0023_1'];
        $sme = ['0018'];
        $laporan = ['0001', '0002', '0003', '0021', '0024', '0025', '0026', '0027'];

        $data = [];

        for ($i = 0; $i < count($nasabah); $i++) {
            $data[] = [
                'tp_department_id' => $nasabah[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 2,
                'tp_submenu_id' => 9,
            ];
        }

        for ($i = 0; $i < count($silk); $i++) {
            $data[] = [
                'tp_department_id' => $silk[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 3,
                'tp_submenu_id' => 9,
            ];
        }

        for ($i = 0; $i < count($dokumen); $i++) {
            $data[] = [
                'tp_department_id' => $dokumen[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 4,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $dokumen[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 5,
                'tp_submenu_id' => 9,
            ];
        }

        for ($i = 0; $i < count($mak); $i++) {
            $data[] = [
                'tp_department_id' => $mak[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 6,
                'tp_submenu_id' => 9,
            ];
        }

        for ($i = 0; $i < count($sme); $i++) {
            $data[] = [
                'tp_department_id' => $sme[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 7,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $sme[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 8,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $sme[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 9,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $sme[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 10,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $sme[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 11,
                'tp_submenu_id' => 9,
            ];
        }

        for ($i = 0; $i < count($laporan); $i++) {
            $data[] = [
                'tp_department_id' => $laporan[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 15,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $laporan[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 16,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $laporan[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 17,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $laporan[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 18,
                'tp_submenu_id' => 9,
            ];
        }

        for ($i = 0; $i < count($tp_department_ids); $i++) {
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 1,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 12,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 13,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 14,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 26,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_level_id' => '505',
                'tp_menu_id' => 27,
                'tp_submenu_id' => 9,
            ];
        }

        $this->db->table('t_permission')->insertBatch($data);

    }
}