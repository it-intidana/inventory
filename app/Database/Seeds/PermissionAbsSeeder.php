<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionAbsSeeder extends Seeder
{
    public function run()
    {
        $tp_department_ids = array(
            '0001', '0002', '0003', '0004', '0005', '0006', '0007', '0008', '0009', '0010',
            '0011', '0012', '0013', '0014', '0015', '0016', '0017', '0018', '0019', '0020',
            '0021', '0022', '0023', '0029', '0025', '0026', '0027', '0028', '0029', '0030'
          );
                  
        $ga = ['0029'];
        $security = ['0030'];

        $data = [];        

        for ($i = 0; $i < count($ga); $i++) {
            $data[] = [
                'tp_department_id' => $ga[$i],
                // 'tp_level_id' => 8,                
                'tp_menu_id' => 4,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $ga[$i],
                // 'tp_level_id' => 8,                
                'tp_menu_id' => 4,
                'tp_submenu_id' => 10,
            ];
            $data[] = [
                'tp_department_id' => $ga[$i],                
                // 'tp_level_id' => 8, 
                'tp_menu_id' => 5,
                'tp_submenu_id' => 14,
            ];
            $data[] = [
                'tp_department_id' => $ga[$i],                
                // 'tp_level_id' => 8, 
                'tp_menu_id' => 5,
                'tp_submenu_id' => 15,
            ];
            $data[] = [
                'tp_department_id' => $ga[$i],                
                // 'tp_level_id' => 8, 
                'tp_menu_id' => 10,
                'tp_submenu_id' => 29,
            ];
            $data[] = [
                'tp_department_id' => $ga[$i],                
                // 'tp_level_id' => 8, 
                'tp_menu_id' => 11,
                'tp_submenu_id' => 29,
            ];
        }

        for ($i = 0; $i < count($security); $i++) {
            $data[] = [
                'tp_department_id' => $security[$i],                
                'tp_menu_id' => 4,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 9,
            ];
            $data[] = [
                'tp_department_id' => $security[$i],                
                'tp_menu_id' => 4,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 10,
            ];
            $data[] = [
                'tp_department_id' => $security[$i],                
                'tp_menu_id' => 5,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 14,
            ];
            $data[] = [
                'tp_department_id' => $security[$i],                
                'tp_menu_id' => 5,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 15,
            ];
        }
        
        for ($i = 0; $i < count($tp_department_ids); $i++) {
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],
                'tp_menu_id' => 1,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 29,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 4,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 7,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 4,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 8,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 4,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 11,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 5,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 12,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 5,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 13,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 5,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 16,
            ];            
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 6,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 17,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 6,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 18,
            ];           
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 6,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 21,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 7,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 22,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 7,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 23,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 7,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 29,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 7,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 25,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 7,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 26,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 10,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 27,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 10,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 28,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 12,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 29,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 13,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 29,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 14,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 29,
            ];
            $data[] = [
                'tp_department_id' => $tp_department_ids[$i],                
                'tp_menu_id' => 15,
                // 'tp_level_id' => 8,
                'tp_submenu_id' => 29,
            ];
        }

        $this->db->table('t_permission')->insertBatch($data);

    }
}