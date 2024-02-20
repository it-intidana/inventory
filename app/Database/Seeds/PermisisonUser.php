<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermisisonUser extends Seeder
{
    public function run()
    {
        $data = [
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 505,
                'tp_menu_id' => 2,
                'tp_submenu_id' => 1,                            
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 505,
                'tp_menu_id' => 8,
                'tp_submenu_id' => 8,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 505,
                'tp_menu_id' => 1,
                'tp_submenu_id' => 8,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 505,
                'tp_menu_id' => 2,
                'tp_submenu_id' => 2,                         
            ],            
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 506,
                'tp_menu_id' => 3,
                'tp_submenu_id' => 3,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 506,
                'tp_menu_id' => 3,
                'tp_submenu_id' => 4,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 506,
                'tp_menu_id' => 1,
                'tp_submenu_id' => 8,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 506,
                'tp_menu_id' => 8,
                'tp_submenu_id' => 8,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 507,
                'tp_menu_id' => 2,
                'tp_submenu_id' => 1,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 507,
                'tp_menu_id' => 2,
                'tp_submenu_id' => 2,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 507,
                'tp_menu_id' => 3,
                'tp_submenu_id' => 2,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 507,
                'tp_menu_id' => 3,
                'tp_submenu_id' => 4,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 507,
                'tp_menu_id' => 1,
                'tp_submenu_id' => 8,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 507,
                'tp_menu_id' => 8,
                'tp_submenu_id' => 8,                         
            ],
            [
                'tp_department_id' => 0013,
                'tp_level_id' => 508,
                'tp_menu_id' => 3,
                'tp_submenu_id' => 4,                         
            ],
        ];
        
        $this->db->table('t_permission')->insertBatch($data);
    }
}
