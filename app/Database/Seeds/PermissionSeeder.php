<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $staffDepart = range(1, 30);
        $kadivDepart = range(31, 60);
        $kadivGA = 29;
        $staffGA = 59;
        $staffAcc = 41;
        $data = [];

        // Kadiv GA
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 2,
            "tp_submenu_id" => 3
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 3,
            "tp_submenu_id" => null
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 4,
            "tp_submenu_id" => null
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 5,
            "tp_submenu_id" => 4
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 5,
            "tp_submenu_id" => 5
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 5,
            "tp_submenu_id" => 6
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 6,
            "tp_submenu_id" => 7
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 6,
            "tp_submenu_id" => 8
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 9
        ];
        $data[] = [
            'tp_mdl_id' => $kadivGA,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 10
        ];

        // Staff GA
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 2,
            "tp_submenu_id" => 3
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 3,
            "tp_submenu_id" => null
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 4,
            "tp_submenu_id" => null
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 5,
            "tp_submenu_id" => 4
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 6,
            "tp_submenu_id" => 7
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 9
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 10
        ];
        $data[] = [
            'tp_mdl_id' => $staffGA,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 11
        ];

        // staff accounting        
        $data[] = [
            'tp_mdl_id' => $staffAcc,
            'tp_menu_id' => 4,
            "tp_submenu_id" => null
        ];
        $data[] = [
            'tp_mdl_id' => $staffAcc,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 9
        ];
        $data[] = [
            'tp_mdl_id' => $staffAcc,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 10
        ];
        $data[] = [
            'tp_mdl_id' => $staffAcc,
            'tp_menu_id' => 7,
            "tp_submenu_id" => 11
        ];

        // kadiv
        for ($i = 0; $i < count($kadivDepart); $i++) {
            $data[] = [
                'tp_mdl_id' => $kadivDepart[$i],
                'tp_menu_id' => 1,
                "tp_submenu_id" => null
            ];
            $data[] = [
                'tp_mdl_id' => $kadivDepart[$i],
                'tp_menu_id' => 2,
                "tp_submenu_id" => 1
            ];
            $data[] = [
                'tp_mdl_id' => $kadivDepart[$i],
                'tp_menu_id' => 2,
                "tp_submenu_id" => 2
            ];
            $data[] = [
                'tp_mdl_id' => $kadivDepart[$i],
                'tp_menu_id' => 7,
                "tp_submenu_id" => 11
            ];
            $data[] = [
                'tp_mdl_id' => $kadivDepart[$i],
                'tp_menu_id' => 11,
                "tp_submenu_id" => null
            ];
            $data[] = [
                'tp_mdl_id' => $kadivDepart[$i],
                'tp_menu_id' => 12,
                "tp_submenu_id" => null
            ];
        }

        // staff
        for ($i = 0; $i < count($staffDepart); $i++) {
            $data[] = [
                'tp_mdl_id' => $staffDepart[$i],
                'tp_menu_id' => 1,
                "tp_submenu_id" => null
            ];
            $data[] = [
                'tp_mdl_id' => $staffDepart[$i],
                'tp_menu_id' => 2,
                "tp_submenu_id" => 1
            ];
            $data[] = [
                'tp_mdl_id' => $staffDepart[$i],
                'tp_menu_id' => 7,
                "tp_submenu_id" => 11
            ];
            $data[] = [
                'tp_mdl_id' => $staffDepart[$i],
                'tp_menu_id' => 11,
                "tp_submenu_id" => null
            ];
            $data[] = [
                'tp_mdl_id' => $staffDepart[$i],
                'tp_menu_id' => 12,
                "tp_submenu_id" => null
            ];
        }

        $this->db->table('t_permission')->insertBatch($data);
    }
}