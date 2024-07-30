<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartKadivSeeder extends Seeder
{
    public function run()
    {
        $depart = array(
            '0001', '0002', '0003', '0004', '0005', '0006', '0007', '0008', '0009', '0010',
            '0011', '0012', '0013', '0014', '0015', '0016', '0017', '0018', '0019', '0020',
            '0021', '0022', '0023', '0024', '0025', '0026', '0027', '0028', '0029', '0030'
          );
          $data = [];

          for ($i = 0; $i < count($depart); $i++) {            
            $data[] = [
                'mdl_depart_id' => $depart[$i],
                'mdl_level_id' => "L03",
            ];                        
        }        
        $this->db->table('m_depart_level')->insertBatch($data);
    }
}